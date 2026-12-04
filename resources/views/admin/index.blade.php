@extends('layouts.app')

@section('content')
    @if (session('status')) <p>{{ session('status') }}</p> @endif

    <h1>Administration</h1>

    <h2>Utilisateurs</h2>
    <ul>
        @forelse ($users as $user)
            <li>{{ $user->name }}</li>
        @empty
            <p>Aucun utilisateur</p>
        @endforelse
    </ul>

    <h2>Commentaires</h2>
    @forelse ($commentaires as $commentaire)
        <article>
            <blockquote>{{ $commentaire->contenu }}</blockquote>
            <small>{{ $commentaire->user->name }}, {{ $commentaire->created_at }}</small>
            <p><a href="{{ route('livres.show', $commentaire->livre) }}">{{ $commentaire->livre->titre }}</a></p>
            <form method="post" action="{{ route('commentaires.destroy', $commentaire) }}">
                @csrf
                @method('DELETE')
                <button type="submit">{{ __('interface.delete') }}</button>
            </form>
        </article>
    @empty
        <p>Aucune historique des commentaires!</p>
    @endforelse
@endsection
