<h1>Créer un livre</h1>
<form method="post" action="{{ route('livres.store') }}" enctype="multipart/form-data">
    @include('livres._form', ['livre' => null])
</form>
