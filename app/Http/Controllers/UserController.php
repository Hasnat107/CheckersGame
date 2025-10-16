<?php

namespace App\Http\Controllers;

use App\Models\MatchRoomModel;
use App\Models\SubscriptionModel;
use App\Models\User;
use App\Models\WithdrawlRequest; // Ensure this model is imported
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function userDashboard()
    {
        $user = Auth::user();

        // Get all the matches where the current user is the winner
        $wins = MatchRoomModel::with('getMatchUser_One', 'getMatchUser_Two', 'getMatchWinner_User')
            ->where('winner_id', $user->id)
            ->count();

        // Get all the matches where the current user is either player one or player two, but not the winner
        $lost = MatchRoomModel::with('getMatchUser_One', 'getMatchUser_Two', 'getMatchWinner_User')
            ->where(function ($query) use ($user) {
                $query->where('user_one', $user->id)
                    ->orWhere('user_two', $user->id);
            })
            ->where('winner_id', '<>', $user->id)
            ->count();

        // Total number of games played (wins + losses)
        $totalGamesPlayed = $wins + $lost;

        $allPlayedGames = MatchRoomModel::with('getMatchUser_One', 'getMatchUser_Two', 'getMatchWinner_User')
            ->where(function ($query) use ($user) {
                $query->where('user_one', $user->id)
                    ->orWhere('user_two', $user->id);
            })
            ->paginate(10);

        $totalGamesCount = $allPlayedGames->total();

        // Calculate the win and lost ratios
        $winRatio = $totalGamesCount > 0 ? ($wins / $totalGamesCount) * 100 : 0;
        $lostRatio = $totalGamesCount > 0 ? ($lost / $totalGamesCount) * 100 : 0;

        return view('userDashboard.index', compact('user', 'wins', 'lost', 'winRatio', 'lostRatio', 'allPlayedGames'));
    }

    public function user_active_games()
    {
        $matchRoom = MatchRoomModel::with('getMatchUser_One', 'getMatchUser_Two', 'getMatchWinner_User')->where('room_status', 1)->latest()->get();
        return view('userDashboard.activeGames.index', compact('matchRoom'));
    }

    public function user_account_balance()
    {
        $SubscriptionModel = SubscriptionModel::where('user_id', auth()->user()->id)->get();
        $user = Auth::user();
        return view('userDashboard.balance.index', compact('SubscriptionModel', 'user'));
    }

    public function user_personal_winning()
    {
        $winningGames = MatchRoomModel::with('getMatchUser_One', 'getMatchUser_Two', 'getMatchWinner_User')->where('winner_id', auth()->user()->id)->get();
        return view('userDashboard.winningGame.index', compact('winningGames'));
    }

    public function cancleSubscribtionList()
    {
        $subscriptionCancle = SubscriptionModel::where(['user_id' => auth()->user()->id, 'status' => 'active'])->first();
        $user = User::where('id', auth()->user()->id)->first();
        return view('userDashboard.cancleSubcribtion.index', compact('subscriptionCancle', 'user'));
    }

    public function cancleSubscribtion()
    {
        $subscriptionCancle = SubscriptionModel::where(['user_id' => auth()->user()->id, 'status' => 'active'])->first();

        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

        $test = $stripe->subscriptions->cancel($subscriptionCancle->subscription_id, []);
        if ($test->status == 'canceled') {
            $subscriptionCancle->delete();
            User::where('id', auth()->user()->id)->update([
                'membership_status' => 0,
            ]);
        }
        return redirect()->back()->with('success', 'Subscription canceled successfully.');
    }

    public function user_details_edit()
    {
        $user = User::where('id', auth()->user()->id)->first();
        return view('userDashboard.userDetails.index', compact('user'));
    }

    public function user_details_update(Request $request)
    {
        if ($request->password) {
            $request->validate([
                'username' => 'required',
                'email' => 'required',
                'password' => 'required',
                'c_password' => 'required|same:password',
            ], [
                'c_password.required' => 'The confirm password field is required.',
                'c_password.same' => 'The confirm password and password must match.',
            ]);
        } else {
            $request->validate([
                'username' => 'required',
                'email' => 'required',
            ]);
        }

        $user = User::where('id', auth()->user()->id)->first();
        $user->username = $request->username;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->bio = $request->bio;
        $user->membership_status = $request->member_ship;

        if ($request->hasFile('image')) {
            $file = $request->image;
            $imageName = time() . '.' . $file->extension();
            $file->move(public_path('user-images'), $imageName);
            $user->image = $imageName;
        }

        if ($request->password) {
            $user->password = Hash::make($request->password); // Use Hash to encrypt password
        }

        $user->save();
        return redirect()->back()->with('success', 'Your details have been updated successfully.');
    }

    public function withdrawalRequestPost(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1',
            'paypal_email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = Auth::user();
        $amount = $request->input('amount');

        if ($amount > $user->balance) {
            return redirect()->back()->with('error', 'Insufficient balance for withdrawal.');
        }

        WithdrawlRequest::create([
            'user_id' => $user->id,
            'paypal_email' => $request->input('paypal_email'),
            'amount' => $amount,
            'status' => 'pending',
        ]);


        return redirect()->back()->with('success', 'Withdrawal request submitted successfully. Amount will be deducted once approved.');
    }

    public function withdrawalRequestDelete($id)
    {
        try {
            $user = auth()->user();
            $withdrawl = WithdrawlRequest::where('id', $id)
                ->where('user_id', $user->id)
                ->first();

            if (!$withdrawl) {
                return redirect()->back()->with('error', 'Withdrawal request not found or not authorized.');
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
