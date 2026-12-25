<x-layout>
    @if ($news)
        <p class="news"><span class="news-text"><strong>{{ __('site.home.news') }}:</strong> <a href="{{ route('articles.show', $news) }}">{{ $news->title }}</a></span></p>
    @endif

    <section class="container block">
        <div class="row align-items-center gy-5 gx-lg-5">
            <div class="col-lg-6 text-center">
                <h1>{{ __('site.about.who') }}</h1>
                <p class="intro">
                    <strong>{{ __('site.about.platform') }}</strong><br>
                    {{ __('site.home.goal') }}<br>
                    {{ __('site.home.since') }}
                </p>
                <a class="btn btn-warning" href="{{ route('about') }}">{{ __('site.home.more') }}</a>
            </div>
            <div class="col-lg-6">
                <img class="img-fluid d-block mx-auto" src="{{ asset('img/students.jpg') }}" alt="{{ __('site.home.photo') }}" width="603" height="348">
            </div>
        </div>
    </section>

    <section class="container block" id="contact">
        <h2 class="text-center">{{ __('site.contact.title') }}</h2>
        <div class="row g-4">
            <div class="col-lg-6">
                <form class="contact" action="{{ route('messages.store') }}" method="post">
                    @csrf
                    @if (session('sent'))
                        <p class="alert alert-success" role="status">{{ session('sent') }}</p>
                    @endif
                    @if ($errors->any())
                        <p class="alert alert-danger" role="alert">{{ __('site.form.fix') }}</p>
                    @endif
                    <x-field name="name" :label="__('site.contact.name')" :value="auth()->user()?->name" maxlength="100" autocomplete="name" required />
                    <x-field name="email" type="email" :label="__('site.contact.email')" :value="auth()->user()?->email" autocomplete="email" required />
                    <x-field name="subject" :label="__('site.contact.subject')" maxlength="150" required />
                    <x-field name="message" :label="__('site.contact.message')" rows="4" maxlength="3000" required />
                    <button class="btn btn-warning" type="submit">{{ __('site.contact.send') }}</button>
                </form>
            </div>
            <div class="col-lg-6">
                <iframe class="map" src="https://www.google.com/maps?q=T%C3%BCrkiye&amp;hl={{ app()->getLocale() }}&amp;z=5&amp;output=embed" title="{{ __('site.home.map') }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>
</x-layout>
