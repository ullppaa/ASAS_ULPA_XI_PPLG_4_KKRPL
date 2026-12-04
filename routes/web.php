<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Halaman Login
Route::get('/', [AuthController::class, 'login'])->name('login');

// Proses Login
Route::post('/login', [AuthController::class, 'prosesLogin'])->name('proses.login');

// Halaman setelah Login
Route::middleware('auth')->group(function () {
    Route::get('/data-guru', function () {

    $gurus = [
    (object) [
        'nip' => '198501012010011001',
        'nama_guru' => 'Andi Setiawan, S.Kom.',
        'nama_mapel' => 'Pemrograman Web'
    ],
    (object) [
        'nip' => '198703152012012002',
        'nama_guru' => 'Rina Marlina, S.Kom.',
        'nama_mapel' => 'Basis Data'
    ],
    (object) [
        'nip' => '198906202014011003',
        'nama_guru' => 'Dedi Kurniawan, S.Kom.',
        'nama_mapel' => 'Pemrograman Berorientasi Objek'
    ],
    (object) [
        'nip' => '198405102009012004',
        'nama_guru' => 'Siti Nurhaliza, S.Kom.',
        'nama_mapel' => 'Dasar-Dasar PPLG'
    ],
    (object) [
        'nip' => '199001252015011005',
        'nama_guru' => 'Budi Santoso, S.Kom.',
        'nama_mapel' => 'Pengembangan Gim'
    ],
    (object) [
        'nip' => '198812122013012006',
        'nama_guru' => 'Fitri Handayani, S.Kom.',
        'nama_mapel' => 'UI/UX Design'
    ],
];

    return view('data-guru', compact('gurus'));

})->name('data.guru');
        
    return view('data-guru', ['gurus' => []]);
})->name('data.guru');

Route::get('/about', function () {
    return view('about');
})->name('about');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
