<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('pages.dashboard');
    })->name('dashboard');

    Route::view('/data-guru', 'pages.data-guru')
        ->name('data-guru');

    Route::view('/tentang', 'pages.tentang')
        ->name('tentang');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
