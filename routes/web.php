<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.dashboard');
});

Route::get('/data-guru', function () {
    return view('pages.data-guru');
});

Route::get('/tentang', function () {
    return view('pages.tentang');
});