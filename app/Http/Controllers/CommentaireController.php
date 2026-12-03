<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnregistrerCommentaireRequest;
use App\Models\Commentaire;
use App\Models\Livre;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class CommentaireController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(Livre $livre): View
    {
        return view('commentaires.create', compact('livre'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EnregistrerCommentaireRequest $request, Livre $livre): RedirectResponse
    {
        $livre->commentaires()->create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('livres.show', $livre)
            ->with('status', __('interface.comment_created'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Commentaire $commentaire): RedirectResponse
    {
        Gate::authorize('delete', $commentaire);

        $livre = $commentaire->livre;

        $commentaire->delete();

        return redirect()->route('livres.show', $livre)
            ->with('status', __('interface.comment_deleted'));
    }
}
