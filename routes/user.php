<?php

use App\Http\Controllers\PaymentGateways\NowPaymentGatewayController;
use App\Livewire\User\Notifications\NotificationHistory;
use App\Livewire\User\Payments\PaymentHistory;
use App\Livewire\User\Profile;
use App\Livewire\User\UserDashboard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;




/*
    ------------------- Admin --------------------
*/

Route::middleware('auth', 'check_if_admin')->prefix('user')->name("user.")->group(function () {
    Route::get('/dashboard', UserDashboard::class)->name("dashboard");
    // Route::get('/profile', Profile::class)->name("profile");
    // Route::get('/notifications', NotificationHistory::class)->name("notifications");
    // Route::get('/payment-history', PaymentHistory::class)->name("payment-history");

    // payment gateway
    // Route::get('/nowpayments/callback', [NowPaymentGatewayController::class, 'handle'])->name('nowpayments.callback');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');
