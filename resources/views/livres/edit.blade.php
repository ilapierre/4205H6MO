<h1>Modifier un livre</h1>
<form method="post" action="{{ route('livres.update', $livre) }}">
    @method('PATCH')
    @include('livres._form')
</form>
