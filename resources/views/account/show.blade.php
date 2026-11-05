@extends('layouts.app')

@section('content')
    <h1>Mon compte : {{ $user->name }}</h1>

    <h2>Livres</h2>
    @forelse ($livres as $livre)
        <h3>{{ $livre->titre }}</h3>
        <ul>
            <li>Genre: {{ $livre->genre }}</li>
            <li>Resumé: {{ $livre->resume }}</li>
            <li>Statut: {{ $livre->statut }}</li>
        </ul>
    @empty
        <p>Aucune livre ajouté!</p>
    @endforelse

    <h2>Commentaires</h2>
    @forelse ($commentaires as $commentaire)
        Publié à {{ $commentaire->created_at }}</li>
        <ul>
            <li>{{ $commentaire->contenu }}</li>
        </ul>
    @empty
        <p>Aucune historique des commentaires!</p>
    @endforelse
@endsection
