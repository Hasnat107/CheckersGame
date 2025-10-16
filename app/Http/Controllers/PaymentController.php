<?php

namespace App\Http\Controllers;

use App\Models\CustomerStripeDeposit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Stripe;
use Stripe\Exception\ApiErrorException;
use App\Models\WithdrawlRequest;
use GuzzleHttp\Client;
use PayPalCheckoutSdk\Core\PayPalHttpClient;
use PayPalCheckoutSdk\Core\SandboxEnvironment;
use PayPalCheckoutSdk\Plans\PlansCreateRequest;
use PayPalCheckoutSdk\Subscriptions\SubscriptionsCreateRequest;

class PaymentController extends Controller
{
    public function payment_authorization()
    {
        return view('website.payments.payment-authorization');
    }

    //     public function payment_deposit(Request $request)
    //     {
    //         $request->validate([
    //             "name" => "required|string",
    //             "card_number" => "required|numeric|digits:16",
    //             "cvc" => "required|numeric|digits_between:3,4",
    // //            "save_card" => "required",
    //             "exp_month" => "required|numeric|digits_between:1,2|between:1,12",
    //             "exp_year" => "required|numeric|digits:2|gte:23",
    //             'amount' => 'required|numeric|min:1|max:999999',
    //             // Add the custom validation rule for future expiry date
    //             function ($attribute, $value, $fail) use ($request) {
    //                 $expiryDate = Carbon::createFromDate($request->year, $request->month);
    //                 if ($expiryDate->isPast()) {
    //                     $fail('The card has expired. Please provide a valid expiry date.');
    //                 }
    //             },
    //         ]);

    //         Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

    //         /** Create a Stripe Charge */
    //         try {

    //             $token = 'tok_visa';
    //             $user = auth()->user();
    //             $description = 'Payment Deposit';
    //             $response = $this->stripePayment($user->email, $token, $request->amount, $description);

    //             if ($response['status'] == 'succeeded') {
    //                 $deposit = new CustomerStripeDeposit();
    //                 $deposit->user_id = $user->id;
    //                 $deposit->amount = $request->amount;
    //                 $deposit->currency = 'USD';
    //                 $deposit->customer_id = $response['customer'];
    //                 $deposit->charge_id = $response['id'];
    //                 $deposit->payment_intent_id = $response['payment_intent'];
    //                 $deposit->receipt_url = $response['receipt_url'];
    //                 $deposit->description = $description;
    //                 $deposit->save();
    //                 $user->balance += $request->amount; // Add the deposited amount to the user's balance
    //                 $user->stripe_customer_id = $response['customer']; // Add the deposited amount to the user's balance
    //                 $user->save();
    //                 return redirect()->route('play.Game')->with('success', 'Deposit successful!');
    //             } else {
    //                 return redirect()->back()->with('error', 'Payment failed. Please try again.');
    //             }
    //         } catch (\Exception $e) {
    //             return redirect()->back()->with('error', $e->getMessage());
    //         }
    //     }

    private function getAccessToken()
    {
        $client = new \GuzzleHttp\Client();
        $response = $client->post('https://api-m.paypal.com/v1/oauth2/token', [
            // $response = $client->post('https://api-m.sandbox.paypal.com/v1/oauth2/token', [ // Changed to sandbox URL
            'auth' => [env('PAYPAL_CLIENT_ID'), env('PAYPAL_CLIENT_SECRET')],
            'form_params' => [
                'grant_type' => 'client_credentials',
            ],
        ]);

        $data = json_decode($response->getBody(), true);
        return $data['access_token'];
    }

    public function payment_deposit(Request $request)
    {
        $request->validate([
            "name" => "required|string",
            "exp_month" => "required|numeric|digits_between:1,2|between:1,12",
            "exp_year" => "required|numeric|digits:2|gte:23",
            'amount' => 'required|numeric|min:1|max:999999',
        ]);

        $user = auth()->user();
        $amount = $request->amount;
        $description = 'Payment Deposit';

        try {
            $accessToken = $this->getAccessToken();
            $client = new \GuzzleHttp\Client();

            // Step 1: Create an order in PayPal
            // $orderResponse = $client->post('https://api-m.sandbox.paypal.com/v2/checkout/orders', [
            $orderResponse = $client->post('https://api-m.paypal.com/v2/checkout/orders', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'intent' => 'CAPTURE',
                    'purchase_units' => [
                        [
                            'amount' => [
                                'currency_code' => 'USD',
                                'value' => number_format($amount, 2, '.', ''),
                            ],
                            'description' => $description,
                        ],
                    ],
                    'application_context' => [
                        'brand_name' => 'Checkers4Money',
                        'return_url' => route('paypal.deposit.success'),
                        'cancel_url' => route('paypal.deposit.cancel'),
                    ],
                ],
            ]);

            $orderData = json_decode($orderResponse->getBody(), true);
            $approvalUrl = collect($orderData['links'])->firstWhere('rel', 'approve')['href'];

            // Redirect the user to PayPal for approval
            return redirect($approvalUrl);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function handlePayPalDepositSuccess(Request $request)
    {
        $accessToken = $this->getAccessToken();
        $client = new \GuzzleHttp\Client();

        try {
            $orderId = $request->query('token'); // PayPal returns the token as the order ID

            // Step 2: Capture the payment
            $captureResponse = $client->post('https://api-m.paypal.com/v2/checkout/orders/' . $orderId . '/capture', [
                // $captureResponse = $client->post('https://api-m.sandbox.paypal.com/v2/checkout/orders/' . $orderId . '/capture', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ],
            ]);

            $captureData = json_decode($captureResponse->getBody(), true);
            if ($captureData['status'] === 'COMPLETED') {
                $user = auth()->user();
                $amount = $captureData['purchase_units'][0]['payments']['captures'][0]['amount']['value'];
                $transactionId = $captureData['purchase_units'][0]['payments']['captures'][0]['id'];

                // Save deposit details to the database
                $deposit = new CustomerStripeDeposit();
                $deposit->user_id = $user->id;
                $deposit->amount = $amount;
                $deposit->currency = 'USD';
                $deposit->customer_id = $user->id; // Use user ID or other identifier
                $deposit->charge_id = $transactionId;
                $deposit->payment_intent_id = $transactionId;
                $deposit->receipt_url = ''; // PayPal may not provide this directly
                $deposit->description = 'Payment Deposit';
                $deposit->save();

                // Update user's balance
                $user->balance += $amount;
                $user->save();

                return redirect()->route('play.Game')->with('success', 'Deposit successful!');
            } else {
                return redirect()->route('home')->with('error', 'Payment was not completed. Please try again.');
            }
        } catch (\Exception $e) {
            return redirect()->route('home')->with('error', 'Error: ' . $e->getMessage());
        }
    }


    public function withdrawFunds(Request $request)
    {
        dd('No way!');
        $user = auth()->user();
        $amount = 1000; // Replace with the amount the user wants to withdraw (in cents)

        // Set Stripe API key (use the platform's secret key, not the user's)
        Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            // Create a transfer to the connected Stripe account using the Customer ID
            $transfer = \Stripe\Transfer::create([
                'amount' => $amount,
                'currency' => 'usd', // Replace with the desired currency code
                'destination' => $user->stripe_customer_id, // Stripe Customer ID of the connected account
                'description' => 'Withdrawal from platform to connected account',
            ]);
            dd($transfer, 9);

            // Handle the transfer response as needed
            // For example, you can update your database to mark the funds as withdrawn
            // $transfer->id will give you the transfer ID, which you can use for reference

            // Add your database update logic here, for example:
            $user->balance -= $amount; // Deduct the transferred amount from the user's balance
            $user->save(); // Save the updated user balance to the database
            dd($transfer);
            return back()->with('success', 'Withdrawal successful!');
        } catch (\Stripe\Exception\CardException $e) {
            dd(1);
            // Handle card errors (e.g., insufficient funds, card declined)
            return back()->with('error', $e->getMessage());
        } catch (\Stripe\Exception\InvalidRequestException $e) {
            dd($e->getMessage());
            // Handle invalid request errors
            return back()->with('error', $e->getMessage());
        } catch (\Stripe\Exception\AuthenticationException $e) {
            dd(3);
            // Handle authentication errors
            return back()->with('error', $e->getMessage());
        } catch (\Stripe\Exception\ApiConnectionException $e) {
            // Handle API connection errors
            return back()->with('error', 'Network error. Please try again later.');
        } catch (\Stripe\Exception\ApiErrorException $e) {
            // Handle other API errors
            return back()->with('error', 'An error occurred. Please try again later.');
        }
    }

    public function withdrawalRequest()
    {
        $user = auth()->user();
        $withdrawls = WithdrawlRequest::where('user_id', $user->id)->get();
        return view('userDashboard.withdrawalRequest', compact('user', 'withdrawls'));
    }

    public function withdrawalRequestPost(Request $request)
    {
        try {
            $request->validate([
                'paypal_email' => 'required|email',
                'amount' => 'required|numeric|min:1'
            ]);

            $user = auth()->user();

            // Ensure the user has enough balance
            if ($user->balance < $request->amount) {
                return back()->with('error', 'Insufficient balance for this withdrawal.');
            }

            WithdrawlRequest::create([
                'user_id' => $user->id,
                'paypal_email' => $request->paypal_email,
                'amount' => $request->amount,
                'status' => 'pending',
            ]);

            // DON'T deduct balance here - it will be deducted when admin accepts
            // $user->balance -= $request->amount;  // REMOVE THIS LINE
            // $user->save();  // REMOVE THIS LINE

            return back()->with('success', 'Your withdrawal request has been submitted and is pending approval.');
        } catch (Exception $ex) {
            return back()->with('error', 'Error: ' . $ex->getMessage());
        }
    }
    public function withdrawalRequestDelete($id)
    {
        try {
            $user = auth()->user();
            $withdrawl = WithdrawlRequest::where('id', $id)->where('user_id', $user->id)->first();

            if (!$withdrawl) {
                return redirect()->back()->with('error', 'Withdrawal request not found.');
            }

            if ($withdrawl->status !== 'pending') {
                return redirect()->back()->with('error', 'Only pending withdrawal requests can be deleted.');
            }

            $withdrawl->delete();

            return redirect()->back()->with('success', 'Withdrawal request deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
