<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\HalamanDepanController;

// HALAMAN DEPAN (Langsung tampil gaya Figma menyusun ke bawah)
Route::get('/', function () {
    $tentang = DB::table('tbl_tentang')->first();
    $gurus = DB::table('tbl_guru')
        ->leftJoin('tbl_mapel', 'tbl_guru.id_mapel', '=', 'tbl_mapel.id_mapel')
        ->select('tbl_guru.*', 'tbl_mapel.nama_mapel')
        ->get();

    return view('pages.pplg-figma', compact('tentang', 'gurus'));
})->name('halaman-depan');

// HALAMAN DEPAN LAMA (Tetap tersedia jika sewaktu-waktu dibutuhkan)
Route::get('/halaman-depan-lama', [HalamanDepanController::class, 'index'])
    ->name('halaman-depan.lama');

// TAMPILAN GAYA FIGMA - DESKTOP 1 (Bisa diakses umum tanpa login)
Route::get('/pplg', function () {
    $tentang = DB::table('tbl_tentang')->first();
    $gurus = DB::table('tbl_guru')
        ->leftJoin('tbl_mapel', 'tbl_guru.id_mapel', '=', 'tbl_mapel.id_mapel')
        ->select('tbl_guru.*', 'tbl_mapel.nama_mapel')
        ->get();

    return view('pages.pplg-figma', compact('tentang', 'gurus'));
})->name('pplg.figma');

// DATA GURU PUBLIK - DESKTOP 2 (Bisa diakses umum tanpa login)
Route::get('/profil-guru', function () {
    $gurus = DB::table('tbl_guru')
        ->leftJoin('tbl_mapel', 'tbl_guru.id_mapel', '=', 'tbl_mapel.id_mapel')
        ->select('tbl_guru.*', 'tbl_mapel.nama_mapel')
        ->get();

    return view('pages.public-data-guru', compact('gurus'));
})->name('public.data-guru');

// TENTANG PUBLIK - DESKTOP 3 (Bisa diakses umum tanpa login)
Route::get('/profil-tentang', function () {
    $tentang = DB::table('tbl_tentang')->first();
    return view('pages.public-tentang', compact('tentang'));
})->name('public.tentang');

// HALAMAN LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// HALAMAN SETELAH LOGIN (ADMIN)
Route::middleware('auth')->group(function () {

    // DASHBOARD ADMINISTRATOR
    Route::get('/dashboard', function () {
        return view('pages.dashboard');
    })->name('dashboard');

    // DATA GURU ADMIN
    Route::get('/data-guru', [GuruController::class, 'index'])
        ->name('data-guru');

    // TAMBAH GURU
    Route::get('/guru/create', [GuruController::class, 'create'])
        ->name('guru.create');

    // SIMPAN GURU
    Route::post('/guru', [GuruController::class, 'store'])
        ->name('guru.store');

    // EDIT GURU
    Route::get('/guru/{id}/edit', [GuruController::class, 'edit'])
        ->name('guru.edit');

    // UPDATE GURU
    Route::put('/guru/{id}', [GuruController::class, 'update'])
        ->name('guru.update');

    // HAPUS GURU
    Route::delete('/guru/{id}', [GuruController::class, 'destroy'])
        ->name('guru.destroy');

    // TENTANG ADMIN
    Route::get('/tentang', [TentangController::class, 'index'])
        ->name('tentang');

    Route::get('/tentang/edit', [TentangController::class, 'edit'])
        ->name('tentang.edit');

    Route::put('/tentang', [TentangController::class, 'update'])
        ->name('tentang.update');

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});