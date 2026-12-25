<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

// Four short articles, each in the three languages of the site. The texts are in database/seeders/articles.
// أربع مقالات قصيرة، كل واحدة منها بلغات الموقع الثلاث، ونصوصها في مجلد بجانب هذا الملف
class ArticleSeeder extends Seeder
{
    private const DATES = [
        // The news of the first version of the site keeps its date.
        // خبر الموقع الأول يبقى بتاريخه
        'dumlupinar-yos' => '2023-12-30',
        'what-is-yos' => '2026-12-26',
        'state-or-private' => '2026-12-26',
        'sat' => '2026-12-26',
    ];

    public function run(): void
    {
        foreach (self::DATES as $file => $date) {
            foreach (array_keys(config('app.locales')) as $locale) {
                // The first line is the title, the rest is the text.
                // السطر الأول هو العنوان والباقي هو النص
                [$title, $body] = explode("\n", trim(str_replace("\r", '', file_get_contents(__DIR__."/articles/$file.$locale.md"))), 2);
                $title = ltrim($title, '# ');

                Article::firstOrCreate(['locale' => $locale, 'title' => $title], [
                    'body' => trim($body),
                    'in_news_bar' => $file === 'dumlupinar-yos',
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
            }
        }
    }
}
