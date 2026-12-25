<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        return view('articles.index', [
            'articles' => Article::inCurrentLanguage()->latest()->latest('id')->paginate(10),
        ]);
    }

    public function show(Article $article): View
    {
        return view('articles.show', ['article' => $article]);
    }

    public function create(): View
    {
        return view('articles.form', ['article' => new Article(['locale' => app()->getLocale()])]);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $article = Article::create($request->validated());

        return redirect()->route('articles.show', $article)->with('status', __('site.article.added'));
    }

    public function edit(Article $article): View
    {
        return view('articles.form', ['article' => $article]);
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $article->update($request->validated());

        return redirect()->route('articles.show', $article)->with('status', __('site.article.changed'));
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('articles.index')->with('status', __('site.article.deleted'));
    }
}
