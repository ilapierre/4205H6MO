<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\RechercheLivreController;

Route::get('/recherche/livres', RechercheLivreController::class)
    ->name('recherche.livres');

Route::resource('livres', LivreController::class);

Route::get('/', function () {
    return view('welcome');
});
