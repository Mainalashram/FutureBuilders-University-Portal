<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

// An article is written in one language and appears only when the site is in that language.
// تُكتب المقالة بلغة واحدة وتظهر عندما يكون الموقع بهذه اللغة
class Article extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = ['locale', 'title', 'body', 'in_news_bar'];

    protected $casts = ['in_news_bar' => 'boolean'];

    protected function slugSource(): string
    {
        // Every language can have an article with the same name.
        // قد تحمل مقالتان بلغتين مختلفتين الاسم نفسه
        return "$this->title $this->locale";
    }

    public function scopeInCurrentLanguage(Builder $query): void
    {
        $query->where('locale', app()->getLocale());
    }

    // The newest article that was marked for the yellow bar of the home page.
    // أحدث مقالة اختيرت لشريط الأخبار الأصفر في الصفحة الرئيسية
    public static function news(): ?self
    {
        return self::inCurrentLanguage()->where('in_news_bar', true)->latest()->latest('id')->first();
    }

    // Markdown becomes HTML, code that somebody typed into the text stays harmless text.
    // يتحول النص إلى فقرات وعناوين، وأي شيفرة مكتوبة داخله تبقى نصًا بلا ضرر
    public function html(): HtmlString
    {
        return new HtmlString(Str::markdown($this->body, ['html_input' => 'escape', 'allow_unsafe_links' => false]));
    }

    // The first paragraph without any marks, a long one ends after a whole word.
    // الفقرة الأولى دون أي علامات، وتنتهي الطويلة منها بعد كلمة كاملة
    public function summary(): string
    {
        preg_match('/<p>(.*?)<\/p>/s', $this->html(), $paragraph);
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($paragraph[1] ?? $this->html()), ENT_QUOTES)));

        return mb_strlen($text) <= 180 ? $text : preg_replace('/\s+\S*$/u', '', mb_substr($text, 0, 180)).'…';
    }
}
