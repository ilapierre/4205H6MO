@extends('layouts.app')

@section('title', $livre->titre)

@section('content')
@if (session('status')) <p>{{ session('status') }}</p> @endif

<p><a href="{{ route('livres.index') }}">{{ __('interface.back_to_books') }}</a></p>

<article>
    @if ($livre->image_path)
        <img src="{{ Storage::disk('public')->url($livre->image_path) }}"
             alt="{{ $livre->titre }}">
    @endif
    <h2>{{ $livre->titre }}</h2>
    <p>{{ __('interface.by', ['name' => $livre->auteur->nom]) }}</p>
    <p>{{ __('interface.genre', ['genre' => $livre->genre]) }}</p>
    <p>{{ __('interface.status', ['status' => $livre->statut->value]) }}</p>
    <p>{{ $livre->resume }}</p>
</article>

<section>
    <h2>{{ __('interface.comments') }}</h2>

    @auth
        <p><a href="{{ route('commentaires.create', $livre) }}">{{ __('interface.add_comment') }}</a></p>
    @endauth

    @forelse ($livre->commentaires as $commentaire)
        <article>
            <p @class(['divulgation' => $commentaire->est_divulgation])>{{ $commentaire->contenu }}</p>
            <small>{{ $commentaire->user->name }}, {{ $commentaire->created_at }}</small>
            @can('delete', $commentaire)
                <form method="post" action="{{ route('commentaires.destroy', $commentaire) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">{{ __('interface.delete_comment') }}</button>
                </form>
            @endcan
        </article>
    @empty
        <p>{{ __('interface.no_comments') }}</p>
    @endforelse
</section>

@auth
    <form method="post" action="{{ route('livres.vote.store', $livre) }}">
        @csrf
        <button type="submit" @disabled(auth()->user()->cannot('voter', $livre))>{{ __('interface.vote') }}</button>
        @if ($livre->votes()->where('user_id', auth()->id())->exists())
            <span>{{ __('interface.vote_recorded') }}</span>
        @elseif ($livre->date_lecture)
            <span>{{ __('interface.book_already_voted') }}</span>
        @elseif (auth()->user()->cannot('voter', $livre))
            <span>{{ __('interface.vote_already_this_month') }}</span>
        @endif
    </form>
@endauth

@can('update', $livre)
    <p><a href="{{ route('livres.edit', $livre) }}">{{ __('interface.edit') }}</a></p>
@endcan

@can('delete', $livre)
    <form method="post" action="{{ route('livres.destroy', $livre) }}">
        @csrf
        @method('DELETE')
        <button type="submit">{{ __('interface.delete') }}</button>
    </form>
@endcan
@endsection
