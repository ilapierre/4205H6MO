@extends('layouts.app')

@section('title', __('interface.history'))

@section('content')
<h2>{{ __('interface.history') }}</h2>

@forelse ($livres as $livre)
    <article>
        <h3>
            {{ $livre->date_lecture->translatedFormat('F Y') }}
            <a href="{{ route('livres.show', $livre) }}">{{ $livre->titre }}</a>
        </h3>
    </article>
@empty
    <p>{{ __('interface.no_history') }}</p>
@endforelse

{{ $livres->links() }}
@endsection
