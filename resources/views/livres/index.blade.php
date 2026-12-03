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

<h2>{{ __('interface.books') }}</h2>

@forelse ($livres as $livre)
    <article>
        <h3><a href="{{ route('livres.show', $livre) }}">{{ $livre->titre }}</a></h3>
    </article>
@empty
    <p>{{ __('interface.no_books') }}</p>
@endforelse

@can('create', \App\Models\Livre::class)
    <br><p><a href="{{ route('livres.create') }}">{{ __('interface.create_book') }}</a></p>
@endcan

{{ $livres->links() }}
@endsection

@push('scripts')
<script src="{{ asset('js/recherche.js') }}" defer></script>
@endpush
