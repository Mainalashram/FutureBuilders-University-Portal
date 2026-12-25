@php($title = __($article->exists ? 'site.article.edit' : 'site.article.new'))
<x-layout :title="$title">
    <x-panel :title="$title" wide>
        <form action="{{ $article->exists ? route('articles.update', $article) : route('articles.store') }}" method="post">
            @csrf
            @if ($article->exists)
                @method('put')
            @endif

            <x-choice name="locale" :label="__('site.article.locale')" :options="config('app.locales')" :value="$article->locale" :hint="__('site.article.locale_hint')" />
            <x-field name="title" :label="__('site.article.title')" :value="$article->title" maxlength="150" dir="auto" required />
            <x-field name="body" :label="__('site.article.body')" :value="$article->body" :hint="__('site.article.body_hint')" rows="12" maxlength="20000" dir="auto" required />
            <div class="mb-3">
                <x-tick name="in_news_bar" :label="__('site.article.in_news_bar')" :checked="$article->in_news_bar" />
            </div>

            <button class="btn btn-warning" type="submit">{{ __('site.form.save') }}</button>
        </form>
    </x-panel>
</x-layout>
