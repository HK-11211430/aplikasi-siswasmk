<?php

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\SiswaController;

// Route::get('/', function () {
//     return view('welcome');
// });
// // Route ini akan menangani semua request CRUD untuk siswa
// Route::resource('siswa', SiswaController::class);

// Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Auth; // Tambahkan ini

Route::get('/', function () {
    return view('auth.login'); // Ganti dengan view yang sesuai
});

Auth::routes(); // Rute untuk otentikasi (login, register, logout)

// Grup route yang memerlukan otentikasi
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::resource('siswa', SiswaController::class);
});
