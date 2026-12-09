<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;

// Halaman Login Admin
Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

// Proses Login Admin
Route::post('/login', [AuthController::class, 'prosesLogin'])
    ->name('proses.login');

// Halaman yang bisa dibuka semua pengunjung
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/data-guru', [GuruController::class, 'index'])
    ->name('data.guru');

Route::get('/about', function () {
    return view('about');
})->name('about');

// Fitur khusus admin
Route::middleware('auth')->group(function () {

    // Tambah guru
    Route::post('/data-guru', [GuruController::class, 'store'])
        ->name('guru.store');

    // Edit guru
    Route::put('/data-guru/{id}', [GuruController::class, 'update'])
        ->name('guru.update');

    // Hapus guru
    Route::delete('/data-guru/{id}', [GuruController::class, 'destroy'])
        ->name('guru.destroy');

    // Logout admin
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
