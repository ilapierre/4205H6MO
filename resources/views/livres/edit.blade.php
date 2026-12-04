@extends('layouts.app')

@section('title', __('interface.edit_book'))

@section('content')
@if (session('status')) <p>{{ session('status') }}</p> @endif

<h2>{{ __('interface.edit_book') }}</h2>
<form method="post" action="{{ route('livres.update', $livre) }}" enctype="multipart/form-data">
    @method('PATCH')
    @include('livres._form')
</form>

<p><a href="{{ route('livres.show', $livre) }}">{{ __('interface.cancel') }}</a></p>

@if ($livre->image_path)
    <form id="supprimer-image" method="post" action="{{ route('livres.image.destroy', $livre) }}">
        @csrf
        @method('DELETE')
    </form>
@endif
@endsection
