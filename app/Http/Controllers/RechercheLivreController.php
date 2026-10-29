<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RechercheLivreController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:50'],
        ]);

        $livres = Livre::query()
            ->whereNotNull('created_at')
            ->where('titre', 'like', '%'.$data['q'].'%')
            ->orderBy('titre')
            ->limit(8)
            ->get(['id', 'titre']);

        return response()->json([
            'data' => $livres->map(fn (Livre $livre) => [
                'id' => $livre->id,
                'titre' => $livre->titre,
                'url' => route('livres.show', $livre),
            ]),
        ]);
    }
}
