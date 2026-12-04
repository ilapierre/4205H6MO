@extends('layouts.app')

@section('title', __('interface.classement'))

@section('content')
<h2>{{ __('interface.classement') }}</h2>

@forelse ($livres as $livre)
    <article class="livre">
        @if ($livre->image_path)
            <a href="{{ route('livres.show', $livre) }}">
                <img src="{{ Storage::disk('public')->url($livre->image_path) }}"
                     alt="{{ $livre->titre }}">
            </a>
        @endif
        <div>
            <h3>
                {{ $livres->firstItem() + $loop->index }}.
                <a href="{{ route('livres.show', $livre) }}">{{ $livre->titre }}</a>
            </h3>
            <p>{{ __('interface.by', ['name' => $livre->auteur->nom]) }}</p>
            <p>{{ __('interface.genre', ['genre' => $livre->genre]) }}</p>
            <p>{{ $livre->resume }}</p>
            <p>{{ __('interface.votes', ['count' => $livre->votes_count]) }}</p>
        </div>
    </article>
@empty
    <p>{{ __('interface.no_classement') }}</p>
@endforelse

{{ $livres->links() }}
@endsection
