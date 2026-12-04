<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentaireController;
use App\Http\Controllers\CompteController;
use App\Http\Controllers\HistoriqueController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\ClassementController;
use App\Http\Controllers\RechercheLivreController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\EnsureManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::middleware(['auth', EnsureManager::class])->group(function () {
    Route::get('/administration', [AdminController::class, 'index'])->name('admin.index');
});

Route::get('/inscription', [InscriptionController::class, 'create'])
    ->middleware('guest')->name('register');

Route::post('/inscription', [InscriptionController::class, 'store'])
    ->middleware('guest')->name('register.store');

Route::get('/connexion', [AuthController::class, 'create'])
    ->middleware('guest')->name('login');

Route::post('/connexion', [AuthController::class, 'login'])
    ->middleware(['guest', 'throttle:6,1'])->name('login.store');

Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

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
    ->middleware('auth')->name('livres.image.destroy');

Route::get('/livres/{livre}/commentaires/create', [CommentaireController::class, 'create'])
    ->middleware('auth')->name('commentaires.create');

Route::post('/livres/{livre}/commentaires', [CommentaireController::class, 'store'])
    ->middleware('auth')->name('commentaires.store');

Route::delete('/commentaires/{commentaire}', [CommentaireController::class, 'destroy'])
    ->middleware('auth')->name('commentaires.destroy');

Route::post('/livres/{livre}/vote', [VoteController::class, 'store'])
    ->middleware('auth')->name('livres.vote.store');

Route::resource('livres', LivreController::class)
    ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'auth');

Route::get('/historique', [HistoriqueController::class, 'index'])->name('historique.index');

Route::get('/classement', [ClassementController::class, 'index'])->name('classement.index');

Route::get('/', [LivreController::class, 'index'])->name('home');

Route::get('/compte', [CompteController::class, 'show'])->middleware('auth')->name('account.show');
