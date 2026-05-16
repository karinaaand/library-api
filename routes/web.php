<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('documentation');
});

Route::get('/dokumentasi', function () {
    return view('documentation');
});
