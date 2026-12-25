<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('registration', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('registration', [RegisteredUserController::class, 'store'])->middleware('throttle:forms');

    // First the address for the link, then the page that the link in the e-mail opens
    // أولًا صفحة طلب الرابط، ثم الصفحة التي يفتحها الرابط الموجود في الرسالة
    Route::get('reset_password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('reset_password', [PasswordResetLinkController::class, 'store'])->middleware('throttle:forms')->name('password.email');
    Route::get('reset_password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('new_password', [NewPasswordController::class, 'store'])->middleware('throttle:forms')->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
