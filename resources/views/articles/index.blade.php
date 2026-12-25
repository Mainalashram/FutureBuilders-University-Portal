<x-layout :title="__('site.menu.articles')">
    @can('manage')
        <x-slot:action><a class="btn btn-warning btn-sm" href="{{ route('articles.create') }}">{{ __('site.article.new') }}</a></x-slot>
    @endcan

    <div class="container text-page">
        <h1 class="text-center">{{ __('site.menu.articles') }}</h1>

        @forelse ($articles as $article)
            <article class="teaser">
                <h2><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h2>
                <p class="date"><time datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('d.m.Y') }}</time></p>
                <p>{{ $article->summary() }}</p>
            </article>
        @empty
            <p class="empty">{{ __('site.article.empty') }}</p>
        @endforelse

        {{ $articles->links() }}
    </div>
</x-layout>
