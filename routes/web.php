<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\UniversityController;
use Illuminate\Support\Facades\Route;

// Pages for everybody
// صفحات مفتوحة للجميع
Route::get('/', HomeController::class)->name('home');
Route::redirect('/home', '/');
Route::view('/aboutUs', 'about')->name('about');
Route::post('/messages', [MessageController::class, 'store'])->middleware('throttle:forms')->name('messages.store');

Route::controller(UniversityController::class)->group(function () {
    Route::get('/universities', 'index')->name('universities.index')->defaults('list', 'state');
    Route::get('/private_universities', 'index')->name('universities.private')->defaults('list', 'private');
    Route::get('/exams', 'index')->name('universities.yos')->defaults('list', 'yos');
    Route::get('/sat', 'index')->name('universities.sat')->defaults('list', 'sat');
    Route::get('/exam_schedule', 'schedule')->name('universities.schedule');
});

// Only for an administrator. These come before the pages with a name in the address,
// otherwise "create" would be taken for the name of a university.
// للمدير فقط، وتأتي قبل الصفحات التي في عنوانها اسم
// وإلا لظُنّ عنوان الإضافة اسم جامعة
Route::middleware(['auth', 'can:manage'])->group(function () {
    Route::resource('universities', UniversityController::class)->except('index', 'show');
    Route::resource('articles', ArticleController::class)->except('index', 'show');
    Route::resource('messages', MessageController::class)->only('index', 'update', 'destroy');
});

Route::get('/universities/{university}', [UniversityController::class, 'show'])->name('universities.show');
Route::resource('articles', ArticleController::class)->only('index', 'show');

// The account of the person who is logged in
// حساب الشخص الذي سجّل الدخول
Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
    Route::patch('/account', [AccountController::class, 'update'])->name('account.update');
    Route::delete('/account', [AccountController::class, 'destroy'])->name('account.destroy');
});

require __DIR__.'/auth.php';

// /en, /tr and /ar change the language
// ثلاثة عناوين قصيرة لتغيير اللغة
Route::get('/{locale}', LocaleController::class)->whereIn('locale', array_keys(config('app.locales')))->name('locale');

// A wrong address gets the page of the site in the right language, not a bare error.
// يحصل العنوان الخاطئ على صفحة الموقع باللغة الصحيحة بدل رسالة فارغة
Route::fallback(fn () => abort(404));
