@props(['code'])
@php([$title, $text] = __("site.errors.$code"))
<x-layout :title="$title">
    <div class="container error-page">
        <p class="code" aria-hidden="true">{{ $code }}</p>
        <h1>{{ $title }}</h1>
        <p>{{ $text }}</p>
        <a class="btn btn-warning" href="{{ route('home') }}">{{ __('site.errors.home') }}</a>
    </div>
</x-layout>
