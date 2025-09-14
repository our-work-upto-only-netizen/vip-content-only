<?php

use App\Livewire\Frontend\Vip\FrontendVipContent as VipFrontendVipContent;
use App\Http\Controllers\PaymentGateways\NowPaymentGatewayController;
use App\Livewire\Frontend\FrontendVipContentSingle;
use App\Livewire\Frontend\Vip\FolderPersonContent;
use App\Http\Controllers\SupportTicketController;
use App\Livewire\Frontend\Auth\FrontendLogin;
use App\Livewire\Frontend\Auth\FrontendSignup;
use App\Livewire\Frontend\FrontendAbout;
use App\Livewire\Frontend\FrontendHome;
use App\Livewire\Frontend\Vip\Amateur;
use App\Livewire\Frontend\Vip\Bonus;
use App\Livewire\Frontend\Vip\MostWatched;
use App\Livewire\Frontend\Vip\PersonFolders;
use App\Livewire\Frontend\Vip\PreviewVideo;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

/* 
    |   --- FRONTEND ---
*/

Route::get('/custom-storage-link', function () {
    $target = storage_path('app/public');
    $link = realpath(base_path('..')) . '/storage';


    symlink($target, $link);

    return "Custom symbolic link created";
});

use App\Livewire\UploadMedia;
Route::get('/upload-media', UploadMedia::class);

use App\Livewire\FileUploader;
Route::get('/upload-video', FileUploader::class)->name('upload.video');


Route::post('/support/store', [SupportTicketController::class, 'store'])->name('support.store');


Route::middleware('set_user_language')->group(function () {
    // ------------------- fRONTEND --------------------
    Route::name('frontend.')->group(function () {
        Route::get('/', FrontendHome::class)->name('home');
        Route::get('/about', FrontendAbout::class)->name('about');

        // payment gateway
        Route::get('/nowpayments/callback', [NowPaymentGatewayController::class, 'handle'])->name('nowpayments.callback');

        // vip content
        Route::middleware('check_user_paid')->group(function () {
            Route::get('/vip-content', VipFrontendVipContent::class)->name('vip-content');
            Route::get('/person-folders', PersonFolders::class)->name('person-folders');
            Route::get('/most-watched', MostWatched::class)->name('most-watched');
            Route::get('/amateur', Amateur::class)->name('amateur');


            Route::get('/vip-content/preview-video/{id}', PreviewVideo::class)->name('preview-video');
            Route::get('/vip-content/{name}/{id}', FolderPersonContent::class)->name('folder-person-content');
            Route::get('/vip-content/Bonus', Bonus::class)->name('bonus');
            Route::get('/vip-content-single', FrontendVipContentSingle::class)->name('vip-content-single');
        });

        Route::middleware('guest')->name('auth.')->group(callback: function () {
            Route::get('/login', FrontendLogin::class)->name('login');
            Route::get('/signup', FrontendSignup::class)->name('signup');
        });
    });


    // ------------------- Admin --------------------
    require __DIR__ . '/admin.php';

    // ------------------- User --------------------
    require __DIR__ . '/user.php';

    Route::get('/lang/{locale}', function ($locale) {
        if (!in_array($locale, ['en', 'de'])) {
            return redirect()->back();
        }
        Session::put('lang', $locale);
        return redirect()->back();
    })->name('set-locale');
});
