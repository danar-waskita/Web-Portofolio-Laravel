<?php

use Illuminate\Support\Facades\Route;

// Rute untuk halaman Home (URL utama)
Route::get('/', function () {
    return view('home');
});

// Rute untuk halaman History
Route::get('/history', function () {
    return view('history');
});

// Rute untuk halaman Statistic
Route::get('/statistic', function () {
    return view('statistic');
});

// Rute untuk halaman Contact
Route::get('/contact', function () {
    return view('contact');
});