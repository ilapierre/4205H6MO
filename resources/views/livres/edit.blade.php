<h1>Modifier un livre</h1>
<form method="post" action="{{ route('livres.update', $livre) }}" enctype="multipart/form-data">
    @method('PATCH')
    @include('livres._form')
</form>
