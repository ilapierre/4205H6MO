@if (session('status')) <p>{{ session('status') }}</p> @endif

<label for="search">Rechercher un livre</label>
<input id="search" type="search" autocomplete="off"
       data-search-url="{{ route('recherche.livres') }}"
       data-searching="Recherche en cours..."
       data-empty="Aucun résultat."
       data-count=":count résultat(s)."
       data-error="Recherche temporairement indisponible.">
<p id="search-status" role="status" aria-live="polite"></p>
<ul id="search-results"></ul>

<h1>Livres publiés</h1>

@forelse ($livres as $livre)
    <livre>
        <h2><a href="{{ route('livres.show', $livre) }}">{{ $livre->titre }}</a></h2>
    </livre>
@empty
    <p>Aucun livre publié.</p>
@endforelse

<br><p><a href="{{ route('livres.create') }}">Créer un livre</a></p>

{{ $livres->links() }}

<script src="{{ asset('js/recherche.js') }}" defer></script>
