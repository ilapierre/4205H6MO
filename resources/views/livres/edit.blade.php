<h1>Modifier un livre</h1>
<form method="post" action="{{ route('livres.update', $livre) }}" enctype="multipart/form-data">
    @method('PATCH')
    @include('livres._form')
</form>

@if ($livre->image_path)
    <form id="supprimer-image" method="post" action="{{ route('livres.image.destroy', $livre) }}">
        @csrf
        @method('DELETE')
    </form>
@endif
