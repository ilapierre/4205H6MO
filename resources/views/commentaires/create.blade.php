@extends('layouts.app')

@section('title', __('interface.add_comment'))

@section('content')
<h2>{{ __('interface.add_comment') }}</h2>
<p>{{ __('interface.book', ['title' => $livre->titre]) }}</p>

<form method="post" action="{{ route('commentaires.store', $livre) }}">
    @csrf
    <label for="contenu">{{ __('interface.comment') }}</label>
    <textarea id="contenu" name="contenu" required maxlength="1000">{{ old('contenu') }}</textarea>
    @error('contenu') <p>{{ $message }}</p> @enderror

    <button type="submit">{{ __('interface.add') }}</button>
    <a href="{{ route('livres.show', $livre) }}">{{ __('interface.cancel') }}</a>
</form>
@endsection
