<x-layout :title="__('site.university.lists.'.$list)">
    @can('manage')
        <x-slot:action><a class="btn btn-warning btn-sm" href="{{ route('universities.create') }}">{{ __('site.university.new') }}</a></x-slot>
    @endcan

    <div class="container">
        <h1 class="text-center">{{ __('site.university.lists.'.$list) }}</h1>

        @if ($universities->isEmpty())
            <p class="empty">{{ __('site.university.empty') }}</p>
        @endif

        <ul class="cards">
            @foreach ($universities as $university)
                <li class="card">
                    <x-university-logo :university="$university" />
                    <h2><bdi lang="tr">{{ $university->name }}</bdi></h2>
                    <p>{{ __('site.university.city') }}: {{ $university->cityName() }}</p>
                    {{-- The whole card can be pressed, the link stretches over it. --}}
                    {{-- يمكن الضغط على البطاقة كلها، فالرابط يمتد فوقها --}}
                    <a class="btn btn-warning stretched-link" href="{{ route('universities.show', $university) }}" aria-label="{{ __('site.university.more') }}: {{ $university->name }}">{{ __('site.university.more') }}</a>
                </li>
            @endforeach
        </ul>

        {{ $universities->links() }}
    </div>
</x-layout>
