@extends('layouts.app')

@section('title', __('interface.classement'))

@section('content')
<div id="app"
    data-title="{{ __('interface.classement') }}"
    data-loading="{{ __('interface.loading') }}"
    data-empty="{{ __('interface.no_classement') }}"
    data-error="{{ __('interface.classement_error') }}"
    data-by="{{ __('interface.by') }}"
    data-genre="{{ __('interface.genre') }}"
    data-votes="{{ __('interface.votes') }}"
    data-previous="{{ __('interface.previous') }}"
    data-next="{{ __('interface.next') }}"
    data-page-of="{{ __('interface.page_of') }}"
    data-not-found="{{ __('interface.page_not_found') }}"
    data-back-to-classement="{{ __('interface.back_to_classement') }}"></div>
@endsection

@push('scripts')
    @viteReactRefresh
    @vite('resources/js/spa.jsx')
@endpush
