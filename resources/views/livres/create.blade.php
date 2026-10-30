@extends('layouts.app')

@section('title', __('interface.create_book'))

@section('content')
<h1>{{ __('interface.create_book') }}</h1>
<form method="post" action="{{ route('livres.store') }}" enctype="multipart/form-data">
    @include('livres._form', ['livre' => null])
</form>
@endsection
