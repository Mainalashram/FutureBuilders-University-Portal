<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArticleRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['in_news_bar' => $this->boolean('in_news_bar')]);
    }

    public function rules(): array
    {
        return [
            'locale' => ['required', Rule::in(array_keys(config('app.locales')))],
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:20000'],
            'in_news_bar' => ['boolean'],
        ];
    }
}
