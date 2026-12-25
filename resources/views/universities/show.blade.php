<x-layout :title="$university->name">
    @can('manage')
        <x-slot:action>
            <a class="btn btn-warning btn-sm" href="{{ route('universities.edit', $university) }}">{{ __('site.form.edit') }}</a>
            <form action="{{ route('universities.destroy', $university) }}" method="post" data-confirm="{{ __('site.university.delete_question') }}">
                @csrf
                @method('delete')
                <button class="btn btn-outline-danger btn-sm" type="submit">{{ __('site.form.delete') }}</button>
            </form>
        </x-slot>
    @endcan

    <article class="container details">
        <header>
            <x-university-logo :university="$university" />
            <div>
                <h1><bdi lang="tr">{{ $university->name }}</bdi></h1>
                <p>{{ __('site.university.types.'.$university->type->value) }}</p>
            </div>
        </header>

        <dl class="facts">
            <div><dt>{{ __('site.university.city') }}</dt><dd>{{ $university->cityName() }}</dd></div>
            @if ($university->languages)
                <div><dt>{{ __('site.university.languages') }}</dt><dd>{{ collect($university->languages)->map(fn ($language) => __("site.university.language_names.$language"))->join(app()->getLocale() === 'ar' ? '، ' : ', ') }}</dd></div>
            @endif
            @if ($university->accepted())
                <div><dt>{{ __('site.university.accepts') }}</dt><dd>{{ collect($university->accepted())->map(fn ($way) => __("site.university.accepted.$way"))->join(app()->getLocale() === 'ar' ? '، ' : ', ') }}</dd></div>
            @endif
            @if ($university->requirements)
                <div><dt>{{ __('site.university.requirements') }}</dt><dd class="typed">{{ $university->requirements }}</dd></div>
            @endif
        </dl>

        <h2>{{ __('site.university.dates') }} <x-registration-status :university="$university" /></h2>
        @if ($university->hasDates())
            <dl class="facts">
                @foreach (\App\Models\University::DATES as $date)
                    @if ($university->$date)
                        <div><dt>{{ __("site.university.$date") }}</dt><dd>{{ $university->$date->format('d.m.Y') }}</dd></div>
                    @endif
                @endforeach
                @if ($university->admission_within_hours && ! $university->admission_on)
                    <div><dt>{{ __('site.university.admission_on') }}</dt><dd>{{ __('site.university.within', ['hours' => $university->admission_within_hours]) }}</dd></div>
                @endif
            </dl>
        @else
            <p>{{ __('site.university.no_dates') }}</p>
        @endif

        @if ($university->details)
            <h2>{{ __('site.university.details') }}</h2>
            <p class="typed" dir="auto">{{ $university->details }}</p>
        @endif

        @if (array_filter($university->only(\App\Models\University::LINKS)))
            <h2>{{ __('site.university.links') }}</h2>
            <p class="buttons">
                @foreach (\App\Models\University::LINKS as $link)
                    @if ($university->$link)
                        <a @class(['btn', 'btn-warning' => $link === 'registration_link', 'btn-outline-primary' => $link !== 'registration_link']) href="{{ $university->$link }}">{{ __("site.university.$link") }}</a>
                    @endif
                @endforeach
            </p>
        @endif
    </article>
</x-layout>
