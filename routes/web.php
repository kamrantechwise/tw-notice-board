<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UrgentBannerController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BoardController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('board.show'));

Route::get('/board', [BoardController::class, 'show'])->name('board.show');
Route::get('/board/feed', [BoardController::class, 'feed'])->name('board.feed');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('sections', [SectionController::class, 'index'])->name('sections.index');
    Route::put('sections/{section}', [SectionController::class, 'update'])->name('sections.update');
    Route::post('sections/{section}/toggle', [SectionController::class, 'toggle'])->name('sections.toggle');

    Route::resource('items', ItemController::class)->except(['show']);

    Route::get('banner', [UrgentBannerController::class, 'edit'])->name('banner.edit');
    Route::put('banner', [UrgentBannerController::class, 'update'])->name('banner.update');

    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});
