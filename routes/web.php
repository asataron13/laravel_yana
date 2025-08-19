<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/Home', function () {
    return view('pages.Home');
});


Route::get('/Shop', function () {
    return view('pages.Shop');
});


Route::get('/Cart', function () {
    return view('pages.Cart');
});
