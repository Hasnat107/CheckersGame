<?php

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [WebsiteController::class, 'home'])->name('home');
Route::get('/withdrawFunds', [PaymentController::class, 'withdrawFunds'])->name('withdrawFunds');
Route::get('/about-us', [WebsiteController::class, 'about'])->name('about');
Route::get('/on-going-games', [WebsiteController::class, 'on_going_games'])->name('on.going.games');
Route::get('/blog', [WebsiteController::class, 'blog'])->name('blog');
Route::get('/contact-us', [WebsiteController::class, 'contact'])->name('contact');
Route::get('/how-to-play', [WebsiteController::class, 'howToPlay'])->name('howTo.Play');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login-data', [AuthController::class, 'authentication'])->name('login.data');
Route::get('/signup', [AuthController::class, 'signup'])->name('signup');
Route::post('/signup-data', [AuthController::class, 'signup_authentication'])->name('signup.data');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/user-verified/{id?}', [AuthController::class, 'user_verified'])->name('user_verified');

Route::get('/forgot-password', [AuthController::class, 'forgotpass'])->name('forgotpass');
Route::post('/forgot-password/post', [AuthController::class, 'sendResetLink'])->name('sendResetLink');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');


// Admin Routes
Route::middleware(['admin'])->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::get('/admin-dashboard', 'index')->name('admin');
        Route::get('/admin-profile', 'profile')->name('admin.profile');
        Route::post('/admin-profile/update', 'updateProfile')->name('admin.profile.update');
        Route::get('/admin-website-config', 'config')->name('admin.config');
        Route::get('/admin-match-room', 'matchroom')->name('admin.matchrooms');
        Route::post('/config-data', 'config_data')->name('config.data');

        // Admin Withdrawal Routes
        Route::get('admin/withdrawal-requests', 'getWithdrawalRequests')->name('admin.withdrawalRequests');
        Route::post('admin/withdrawal-request/accept/{id}', 'withdrawalRequestAccept')->name('admin.withdrawalRequestAccept');
        Route::post('admin/withdrawal-request/update/{id}', 'getWithdrawalRequestUpdate')->name('admin.withdrawalRequestUpdate');
        Route::delete('admin/withdrawal-request/delete/{id}', 'getWithdrawalRequestDelete')->name('admin.withdrawalRequestDelete');

        // FAQ Routes
        Route::get('/admin-faq-list', 'faqIndex')->name('admin.faq.list');
        Route::get('/admin-faq-create', 'faqCreate')->name('admin.faq.create');
        Route::post('/admin-faq-storeUpdate/{faqId?}', 'faqStoreUpdate')->name('admin.faq.storeUpdate');
        Route::get('/admin-faq-edit/{faqId}', 'faqEdit')->name('admin.faq.edit');
        Route::get('/admin-faq-delete/{faqId}', 'faqDelete')->name('admin.faq.delete');

        // Inquiries Routes
        Route::get('/admin-inquries-list', 'inquriesIndex')->name('admin.inquries.list');

        // Users Routes
        Route::get('/admin-users-list', 'usersIndex')->name('admin.users.list');

        // Subscriptions Routes
        Route::get('/admin-subscriptions-list', 'subscriptionsIndex')->name('admin.subscriptions.list');

        // Match Room Routes
        Route::get('/admin-matchRoomIndex-list', 'matchRoomIndex')->name('admin.matchRoomIndex.list');
    });
});

// User Authenticated Routes
Route::middleware(['auth'])->group(function () {
    // Game Routes
    Route::get('/play-game', [WebsiteController::class, 'playGame'])->name('play.Game');
    Route::get('/game/{id?}', [GameController::class, 'gamePage'])->name('game.Page');
    Route::post('/new-game', [GameController::class, 'newGame'])->name('new.Game');
    Route::post('/enter-game', [GameController::class, 'enterGame'])->name('enter.Game');
    Route::get('/leave-game/{id?}', [GameController::class, 'leaveGame'])->name('leave.Game');
    Route::get('spectating/{id?}', [GameController::class, 'addSpectators'])->name('add.Spectators');

    // Subscription Routes (with Membership Middleware)
    Route::group(['middleware' => ['MembershipMiddleware']], function () {
        Route::get('/subscription', [SubscriptionController::class, 'view_subscription'])->name('view.subscription');
        Route::post('/buy-subscription', [SubscriptionController::class, 'buy_subscription'])->name('buy.subscription');
    });

    // Payment Routes
    Route::get('/payment-authorization', [PaymentController::class, 'payment_authorization'])->name('payment.authorization');
    Route::post('/payment-deposit', [PaymentController::class, 'payment_deposit'])->name('payment.deposit');
    Route::get('/paypal/deposit/success', [PaymentController::class, 'handlePayPalDepositSuccess'])->name('paypal.deposit.success');
    Route::get('/paypal/deposit/cancel', function () {
        return redirect()->route('home')->with('error', 'Payment was cancelled.');
    })->name('paypal.deposit.cancel');

    // User Withdrawal Routes (MOVED HERE FROM ADMIN GROUP)
    Route::get('/withdrawal-request-page', [PaymentController::class, 'withdrawalRequest'])->name('user.withdrawalRequest');
    Route::post('/user/withdrawal-request-post', [UserController::class, 'withdrawalRequestPost'])->name('user.withdrawalRequestPost');
    Route::delete('/user/withdrawal-request/delete/{id}', [UserController::class, 'withdrawalRequestDelete'])->name('user.withdrawalRequestDelete');

    // User Dashboard Routes
    Route::get('/user-dashbaord', [UserController::class, 'userDashboard'])->name('user.dashbaord');
    Route::get('/user-active-games', [UserController::class, 'user_active_games'])->name('user.active.games');
    Route::get('/user-account-balance', [UserController::class, 'user_account_balance'])->name('user.account.balance');
    Route::get('/user-personal-winning', [UserController::class, 'user_personal_winning'])->name('user.personal.winning');
    Route::get('/user-details-edit', [UserController::class, 'user_details_edit'])->name('user.details.edit');
    Route::post('/user-details-update', [UserController::class, 'user_details_update'])->name('user.details.update');
    Route::get('/user-cancleSubscribtion-list', [UserController::class, 'cancleSubscribtionList'])->name('user.cancleSubscribtion.list');
    Route::get('/user-cancleSubscribtion', [UserController::class, 'cancleSubscribtion'])->name('user.cancleSubscribtion');
});
