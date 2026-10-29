<h1>Livres publiés</h1>

@forelse ($livres as $livre)
    <livre>
        <h2><a href="{{ route('livres.show', $livre) }}">{{ $livre->titre }}</a></h2>
    </livre>
@empty
    <p>Aucun livre publié.</p>
@endforelse

{{ $livres->links() }}
