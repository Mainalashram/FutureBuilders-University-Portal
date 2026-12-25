{{-- For errors where the database may be the problem: this page asks it for nothing. --}}
{{-- للأخطاء التي قد يكون سببها قاعدة البيانات، فهذه الصفحة لا تطلب منها شيئًا --}}
@props(['code'])
@php([$title, $text] = __("site.errors.$code"))
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | {{ __('site.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
    <main class="error-page">
        <img src="{{ asset('img/logo.webp') }}" alt="{{ __('site.name') }}" width="205" height="75">
        <h1>{{ $title }}</h1>
        <p>{{ $text }}</p>
        <a href="{{ url('/') }}">{{ __('site.errors.home') }}</a>
    </main>
</body>
</html>
