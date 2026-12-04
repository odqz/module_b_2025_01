<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventAccessController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PictureController;
use App\Http\Controllers\PictureSizeController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create']);
    Route::post('/login', [AuthController::class, 'store']);

    Route::post('/verify-access-code', [EventAccessController::class, 'store'])->name('verify-access-code');
});

Route::middleware('auth')->group(function () {
    Route::delete('/logout', [AuthController::class, 'destroy']);

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Primary functions
    Route::resource('/events', EventController::class)->name('events', EventController::class)->except(['show']);
    Route::resource('/pictures', PictureController::class)->only(['index', 'store', 'update', 'destroy'])->name('pictures', PictureController::class);
    Route::resource('/orders', OrderController::class)->only(['index', 'update', 'destroy'])->name('orders', OrderController::class);

    // Settings and sub settings options
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::resource('/settings/categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy'])->name('settings.categories', CategoryController::class);
    Route::resource('/settings/picture-sizes', PictureSizeController::class)->only(['index', 'store', 'update', 'destroy'])->name('settings.picture-size', PictureSizeController::class);
    Route::resource('/settings/users', UserController::class)->only(['index', 'store', 'destroy'])->name('settings.users', UserController::class);
});

Route::get('/public-events', [EventController::class, 'publicEvents'])->name('public-events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');