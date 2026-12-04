<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use Illuminate\Contracts\View\View;

class ClassementController extends Controller
{
    public function index(): View
    {
        /* NOTE: Pour la solution:
           * Supplément « Commandes courantes d'Eloquent »
           * https://carbon.nesbot.com/guide/advanced-features/modifiers.html (pour le début et la fin du mois)

            - Ian Lapierre
        */
        $debut = now()->startOfMonth();
        $fin = now()->endOfMonth();

        $livres = Livre::query()
            ->with('auteur:id,nom')
            ->withCount(['votes' => fn ($query) => $query->whereBetween('date_vote', [$debut, $fin])])
            ->whereHas('votes', fn ($query) => $query->whereBetween('date_vote', [$debut, $fin]))
            ->orderBy('votes_count', 'desc')
            ->orderBy('titre', 'asc')
            ->paginate(10);

        return view('classement.index', compact('livres'));
    }
}