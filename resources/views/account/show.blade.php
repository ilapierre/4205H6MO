@extends('layouts.app')

@section('content')
    <h1>Mon compte : {{ $user->name }}</h1>

    <h2>Votes</h2>
    @forelse ($votes as $vote)
        <h3><a href="{{ route('livres.show', $vote->livre) }}">{{ $vote->livre->titre }}</a></h3>
        <ul>
            <li>Genre: {{ $vote->livre->genre }}</li>
            <li>Voté à {{ $vote->date_vote }}</li>
        </ul>
    @empty
        <p>Aucun vote!</p>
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
