@extends('layouts.app')

@section('title', $livre->titre)

@section('content')
@if (session('status')) <p>{{ session('status') }}</p> @endif

<p><a href="{{ route('livres.index') }}">{{ __('interface.back_to_books') }}</a></p>

<article class="livre">
    @if ($livre->image_path)
        <img src="{{ Storage::disk('public')->url($livre->image_path) }}"
             alt="{{ $livre->titre }}">
    @endif
    <div>
        <h2>{{ $livre->titre }}</h2>
        <p>{{ __('interface.by', ['name' => $livre->auteur->nom]) }}</p>
        <p>{{ __('interface.genre', ['genre' => $livre->genre]) }}</p>
        <p>{{ __('interface.status', ['status' => $livre->statut->value]) }}</p>
        <p>{{ $livre->resume }}</p>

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
    </div>
</article>

<section>
    <h3>{{ __('interface.comments') }}</h3>

    @auth
        <p><a href="{{ route('commentaires.create', $livre) }}">{{ __('interface.add_comment') }}</a></p>
    @endauth

    @forelse ($livre->commentaires as $commentaire)
        <article>
            <blockquote @class(['divulgation' => $commentaire->est_divulgation])>{{ $commentaire->contenu }}</blockquote>
            <small>{{ $commentaire->user->name }}, {{ $commentaire->created_at }}</small>
            @can('delete', $commentaire)
                <form method="post" action="{{ route('commentaires.destroy', $commentaire) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">{{ __('interface.delete') }}</button>
                </form>
            @endcan
        </article>
    @empty
        <p>{{ __('interface.no_comments') }}</p>
    @endforelse
</section>

@if (auth()->user()?->can('update', $livre) || auth()->user()?->can('delete', $livre))
    <section>
        <h3>{{ __('interface.management') }}</h3>

        @can('update', $livre)
            <form method="get" action="{{ route('livres.edit', $livre) }}">
                <button type="submit">{{ __('interface.edit_book') }}</button>
            </form>
        @endcan

        @can('delete', $livre)
            <form method="post" action="{{ route('livres.destroy', $livre) }}">
                @csrf
                @method('DELETE')
                <button type="submit">{{ __('interface.delete_book') }}</button>
            </form>
        @endcan
    </section>
@endif
@endsection
