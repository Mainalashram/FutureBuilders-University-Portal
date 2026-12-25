<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Article> */
class ArticleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'locale' => 'en',
            'title' => fake()->unique()->sentence(4),
            'body' => fake()->paragraphs(3, true),
            'in_news_bar' => false,
        ];
    }
}
