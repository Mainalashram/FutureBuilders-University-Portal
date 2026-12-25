<x-layout :title="__('site.about.title')">
    <article class="container text-page">
        <h1>{{ __('site.about.title') }}</h1>

        <h2>{{ __('site.about.who') }}</h2>
        <p><strong>{{ __('site.about.platform') }}</strong><br>{{ __('site.home.goal') }}<br>{{ __('site.home.since') }}</p>

        <h2>{{ __('site.about.why') }}</h2>
        <p>{{ __('site.about.why_text') }}</p>

        <h2>{{ __('site.about.goals') }}</h2>
        <ol>
            @foreach (__('site.about.goals_list') as $goal)
                <li>{{ $goal }}</li>
            @endforeach
        </ol>

        <h2>{{ __('site.about.different') }}</h2>
        <ol>
            @foreach (__('site.about.different_list') as $difference)
                <li>{{ $difference }}</li>
            @endforeach
        </ol>

        <h2>{{ __('site.about.links') }}</h2>
        <p class="buttons">
            <a class="btn btn-warning" href="https://www.instagram.com/p/CdgdA4jIcYJ/">{{ __('site.about.reviews') }}</a>
            <a class="btn btn-warning" href="https://bit.ly/905392326630">{{ __('site.about.call') }}</a>
            <a class="btn btn-outline-primary" href="{{ route('home') }}#contact">{{ __('site.contact.title') }}</a>
        </p>
    </article>
</x-layout>
