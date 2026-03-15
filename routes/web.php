<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// routes/web.php

// routes/web.phpz
use App\Http\Controllers\UniversityController;

Route::get('/university/create', [UniversityController::class, 'create'])->name('create');
Route::post('/universities', [UniversityController::class, 'store'])->name('universities.store');
Route::get('/universities', [UniversityController::class, 'index'])->name('universities');



Route::get('/login', function () {
    return view('admin');
});

Route::get('/registration', function () {
    return view('registration');
});

Route::get('/reset_password', function () {
    return view('reset_password');
});

Route::get('/home', function () {
    return view('universities.index');
});

Route::get('/universities', function () {
    return view('university');
});

Route::get('/private_universities', function () {
    return view('private_universities');
});

Route::get('/exams', function () {
    return view('exams');
});

Route::get('/exam_schedule', function () {
    return view('exam_schedule');
});

Route::get('/sat', function () {
    return view('sat');
});

Route::get('/articles', function () {
    return view('articles');
});

Route::get('/aboutUs', function () {
    return view('aboutUs');
});


Route::get('/', function () {
    return view('universities.index');
});


Route::get('/İstanbulÜniversitesi', function () {
    return view('İstanbulÜniversitesi');
});


Route::get('/BahçeşehirÜniversitesi', function () {
    return view('BahçeşehirÜniversitesi');
});