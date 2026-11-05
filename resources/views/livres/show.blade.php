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
