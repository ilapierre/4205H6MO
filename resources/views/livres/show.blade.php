@if (session('status')) <p>{{ session('status') }}</p> @endif

<article>
    <h1>{{ $livre->titre }}</h1>
    <p>Par {{ $livre->auteur->nom }}</p>
    <p>Genre: {{ $livre->genre }}</p>
    <p>Statut: {{ $livre->statut->value }}</p>
    <p>{{ $livre->resume }}</p>
</article>

<p><a href="{{ route('livres.edit', $livre) }}">Modifier</a></p>
<form method="post" action="{{ route('livres.destroy', $livre) }}">
    @csrf
    @method('DELETE')
    <button type="submit">Supprimer</button>
</form>
