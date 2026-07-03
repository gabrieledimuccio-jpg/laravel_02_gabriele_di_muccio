<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/',[PublicController::class, 'homepage'])->name('homepage');

Route::get('Chi-siamo', function () {
    return view('Chi-siamo');
})->name('chi-siamo');

Route::get('Servizi', function () {
    return view('Servizi');
})->name('Servizi');

// pagine articoli
Route::get('/articoli/{title}',[ArticleController::class, 'articoli'])->name('article');