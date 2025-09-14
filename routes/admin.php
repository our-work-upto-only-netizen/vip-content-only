<?php

use App\Livewire\Admin\AdminDashboard;
use App\Livewire\Admin\AdminPayments;
use App\Livewire\Admin\AdminUsers;
use App\Livewire\Admin\AdminVideos;
use App\Livewire\Admin\Analytics\PlatformAnalytics;
use App\Livewire\Admin\Category\CategoryManager;
use App\Livewire\Admin\Persons\ManagePersonFolders;
use App\Livewire\Admin\Persons\PersonFolders;
use App\Livewire\Admin\Setting\AdminSetting;
use App\Livewire\Admin\UsersTicket;
use App\Livewire\Admin\Video\UploadVideo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


/*
    ------------------- Admin --------------------
*/

Route::middleware('auth', 'check_is_admin')->prefix('admin')->name("admin.")->group(function () {
    Route::get('/dashboard', AdminDashboard::class)->name("dashboard");
    Route::get('/videos', AdminVideos::class)->name("videos");
    Route::get('/users', AdminUsers::class)->name("users");
    Route::get('/payments', AdminPayments::class)->name("payments");

    Route::get('/update', UploadVideo::class)->name("update");
    Route::get('categories', CategoryManager::class)->name('categories.manager');

    Route::get('persons', PersonFolders::class)->name('person-folders.manager');
    Route::get('persons/{person_folder_id}', ManagePersonFolders::class)->name('person-folders.manage');

    Route::get('/tickets', UsersTicket::class)->name("tickets");
    Route::get('/analytics', PlatformAnalytics::class)->name("analytics");
    Route::get('setting', AdminSetting::class)->name('setting');

    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});
