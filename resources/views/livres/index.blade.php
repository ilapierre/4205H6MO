@extends('layouts.app')

@section('title', __('interface.books'))

@section('content')
@if (session('status')) <p>{{ session('status') }}</p> @endif

<label for="search">{{ __('interface.search') }}</label>
<input id="search" type="search" autocomplete="off"
    data-search-url="{{ route('recherche.livres') }}"
    data-searching="{{ __('interface.searching') }}"
    data-empty="{{ __('interface.no_results') }}"
    data-count="{{ __('interface.results') }}"
    data-error="{{ __('interface.search_error') }}">
<p id="search-status" role="status" aria-live="polite"></p>
<ul id="search-results"></ul>

<h1>{{ __('interface.books') }}</h1>

@forelse ($livres as $livre)
    <article>
        <h2><a href="{{ route('livres.show', $livre) }}">{{ $livre->titre }}</a></h2>
    </article>
@empty
    <p>{{ __('interface.no_books') }}</p>
@endforelse

<br><p><a href="{{ route('livres.create') }}">{{ __('interface.create_book') }}</a></p>

{{ $livres->links() }}
@endsection

@push('scripts')
<script src="{{ asset('js/recherche.js') }}" defer></script>
@endpush
