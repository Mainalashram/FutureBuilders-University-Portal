<x-layout :title="$article->title">
    @can('manage')
        <x-slot:action>
            <a class="btn btn-warning btn-sm" href="{{ route('articles.edit', $article) }}">{{ __('site.form.edit') }}</a>
            <form action="{{ route('articles.destroy', $article) }}" method="post" data-confirm="{{ __('site.article.delete_question') }}">
                @csrf
                @method('delete')
                <button class="btn btn-outline-danger btn-sm" type="submit">{{ __('site.form.delete') }}</button>
            </form>
        </x-slot>
    @endcan

    <div class="container text-page">
        {{-- The text keeps its own direction when the visitor changes the language of the site. --}}
        {{-- يحافظ النص على اتجاهه عندما يغيّر الزائر لغة الموقع --}}
        <article lang="{{ $article->locale }}" dir="{{ $article->locale === 'ar' ? 'rtl' : 'ltr' }}">
            <h1>{{ $article->title }}</h1>
            <p class="date"><time datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('d.m.Y') }}</time></p>
            {{ $article->html() }}
        </article>
        <p><a class="btn btn-outline-primary" href="{{ route('articles.index') }}">{{ __('site.article.back') }}</a></p>
    </div>
</x-layout>
