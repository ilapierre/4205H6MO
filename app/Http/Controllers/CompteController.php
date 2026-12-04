<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CompteController extends Controller
{
    public function show(Request $request): View
    {
        return view('account.show', [
            'user' => $request->user(),
            'commentaires' => $request->user()->commentaires()->latest()->get(),
            'votes' => $request->user()->votes()->with('livre')->latest('date_vote')->get()
        ]);
    }
}
