<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Commentaire;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $commentaires = Commentaire::query()
            ->with('user:id,name', 'livre:id,titre')
            ->latest('created_at')
            ->get();

        $users = User::query()
            ->latest('created_at')
            ->get();

        return view('admin.index',
            ['commentaires' => $commentaires],
            ['users' => $users]
        );
    }
}
