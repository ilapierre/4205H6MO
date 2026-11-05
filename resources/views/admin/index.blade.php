@extends('layouts.app')

@section('content')
    <h1>Administration</h1>

    <h2>Commentaires</h2>
    @forelse ($commentaires as $commentaire)
        Publié à {{ $commentaire->created_at }}</li>
        <ul>
            <li>{{ $commentaire->contenu }}</li>
        </ul>
    @empty
        <p>Aucune historique des commentaires!</p>
    @endforelse

    <h2>Utilisateurs</h2>
    <ul>
        @forelse ($users as $user)
            <li>{{ $user->name }}</li>
        @empty
            <p>Aucun utilisateur</p>
        @endforelse
    </ul>
@endsection
