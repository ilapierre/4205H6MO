<?php

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\RechercheLivreController;

Route::get('/recherche/livres', RechercheLivreController::class)
    ->name('recherche.livres');

Route::post('/langue', function (Request $request) {
    $data = $request->validate([
        'locale' => ['required', Rule::in(['fr', 'en'])],
    ]);

    $request->session()->put('locale', $data['locale']);

    return back();
})->name('locale.update');

Route::delete('/livres/{livre}/image', [LivreController::class, 'destroyImage'])
    ->name('livres.image.destroy');

Route::resource('livres', LivreController::class);

Route::get('/', function () {
    return view('welcome');
});
