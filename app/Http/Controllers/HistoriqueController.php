<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use Illuminate\Contracts\View\View;

class HistoriqueController extends Controller
{
    public function index(): View
    {
        $livres = Livre::query()
            ->whereNotNull('date_lecture')
            ->orderByDesc('date_lecture')
            ->paginate(10);

        return view('historique.index', compact('livres'));
    }
}
