@extends('layouts.app')

@section('title', __('interface.create_book'))

@section('content')
<h2>{{ __('interface.create_book') }}</h2>
<form method="post" action="{{ route('livres.store') }}" enctype="multipart/form-data">
    @include('livres._form', ['livre' => null])
</form>
@endsection
