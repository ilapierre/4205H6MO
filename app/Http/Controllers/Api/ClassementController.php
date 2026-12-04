<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClassementResource;
use App\Models\Livre;

class ClassementController extends Controller
{
    public function index()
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

        return ClassementResource::collection($livres);
    }
}