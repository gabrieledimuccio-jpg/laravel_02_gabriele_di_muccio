<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('Chi-siamo', function () {
    return view('Chi-siamo');
});

Route::get('Servizi', function () {
    return view('Servizi');
});