<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use App\Models\Vote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class VoteController extends Controller
{
    public function store(Request $request, Livre $livre): RedirectResponse
    {
        Gate::authorize('voter', $livre);

        Vote::create([
            'user_id' => $request->user()->id,
            'livre_id' => $livre->id,
            'date_vote' => now(),
        ]);

        return redirect()->route('livres.show', $livre)
            ->with('status', __('interface.vote_recorded'));
    }
}
