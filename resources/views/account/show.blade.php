@extends('layouts.app')

@section('content')
    <h1>Mon compte : {{ $user->name }}</h1>
    @forelse ($commentaires as $commentaire)
        <p>{{ $commentaire->title }}</p>
    @empty
        <p>Aucun article.</p>
    @endforelse
@endsection
