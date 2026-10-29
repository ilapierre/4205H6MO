<h1>Créer un livre</h1>
<form method="post" action="{{ route('livres.store') }}">
    @include('livres._form', ['livre' => null])
</form>
