@props(['title' => null])
@php
    $locale = app()->getLocale();
    $rtl = $locale === 'ar';
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    {{-- Without this line a phone shows the page like a desktop, only much smaller. --}}
    {{-- بدون هذا السطر يعرض الهاتف الصفحة كما هي على الحاسوب، لكن أصغر بكثير --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? "$title | " : '' }}{{ __('site.name') }}</title>
    <meta name="description" content="{{ __('site.description') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    {{-- Bootstrap has a second file for languages that are written from right to left. --}}
    {{-- للغات التي تُكتب من اليمين إلى اليسار ملف تنسيق خاص بها --}}
    @if ($rtl)
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" integrity="sha384-dpuaG1suU0eT09tx5plTaGMLBsfDLzUCCUXOY2j/LSvXYuG6Bqs43ALlhIqAJVRb" crossorigin="anonymous">
    @else
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    @endif
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?{{ filemtime(public_path('css/site.css')) }}">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
    <script src="{{ asset('js/site.js') }}?{{ filemtime(public_path('js/site.js')) }}" defer></script>
</head>
<body>
    <a class="skip-link" href="#content">{{ __('site.skip') }}</a>

    <nav class="navbar navbar-expand-lg bg-light" aria-label="{{ __('site.menu.label') }}">
        <div class="container-fluid px-3 px-lg-4">
            <a class="navbar-brand" href="{{ route('home') }}">Future Builders</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="{{ __('site.menu.open') }}">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto">
                    <x-menu-link route="home">{{ __('site.menu.home') }}</x-menu-link>
                    <x-menu-group :label="__('site.menu.universities')" :links="[
                        'universities.index' => __('site.menu.state'),
                        'universities.private' => __('site.menu.private'),
                    ]" />
                    <x-menu-group :label="__('site.menu.articles')" :links="[
                        'universities.yos' => __('site.menu.yos'),
                        'universities.schedule' => __('site.menu.schedule'),
                        'universities.sat' => __('site.menu.sat'),
                        'articles.index' => __('site.menu.all_articles'),
                    ]" />
                    <x-menu-link route="about">{{ __('site.menu.about') }}</x-menu-link>

                    @guest
                        <x-menu-link route="login">{{ __('site.menu.login') }}</x-menu-link>
                    @endguest
                    @can('manage')
                        <x-menu-group :label="__('site.menu.manage')" :count="$unread" :links="[
                            'messages.index' => __('site.menu.messages').($unread ? ' ('.$unread.')' : ''),
                            'universities.create' => __('site.menu.new_university'),
                            'articles.create' => __('site.menu.new_article'),
                        ]" />
                    @endcan
                    @auth
                        <x-menu-link route="account.edit">{{ __('site.menu.account') }}</x-menu-link>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="post">
                                @csrf
                                <button class="nav-link" type="submit">{{ __('site.menu.logout') }}</button>
                            </form>
                        </li>
                    @endauth
                </ul>
                <img class="d-none d-lg-block" src="{{ asset('img/logo.webp') }}" alt="" width="137" height="50">
            </div>
        </div>
    </nav>

    <div class="toolbar">
        <div class="dropdown">
            <button class="tool dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="visually-hidden">{{ __('site.menu.language') }}:</span> {{ config('app.locales')[$locale] }}
            </button>
            <ul class="dropdown-menu">
                @foreach (config('app.locales') as $code => $name)
                    <li><a @class(['dropdown-item', 'active' => $code === $locale]) href="{{ route('locale', $code) }}" lang="{{ $code }}" hreflang="{{ $code }}" rel="nofollow" @if ($code === $locale) aria-current="true" @endif>{{ $name }}</a></li>
                @endforeach
            </ul>
        </div>
        {{ $action ?? '' }}
    </div>

    <main id="content" tabindex="-1">
        @if (session('status'))
            <div class="container">
                <p class="alert alert-success" role="status">{{ session('status') }}</p>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer dir="ltr">&copy; 2023&ndash;2024 Future Builders &ndash; DPU</footer>
</body>
</html>
