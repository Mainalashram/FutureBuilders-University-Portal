<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleTest extends TestCase
{
    use RefreshDatabase;

    private const FORM = ['locale' => 'en', 'title' => 'How to apply', 'body' => "First **step**.\n\n## Second", 'in_news_bar' => '1'];

    public function test_only_an_administrator_can_write(): void
    {
        $article = Article::factory()->create();
        $requests = [
            ['get', '/articles/create'], ['post', '/articles'],
            ['get', "/articles/$article->slug/edit"], ['put', "/articles/$article->slug"], ['delete', "/articles/$article->slug"],
        ];

        foreach ($requests as [$method, $address]) {
            $this->$method($address)->assertRedirect('/login');
        }

        $this->actingAs(User::factory()->create());
        foreach ($requests as [$method, $address]) {
            $this->$method($address)->assertForbidden();
        }
        $this->assertSame(1, Article::count());
    }

    public function test_an_article_is_written_changed_and_deleted(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->get('/articles/create')->assertOk();
        $this->post('/articles', self::FORM)->assertRedirect('/articles/how-to-apply-en');
        $this->get('/articles/how-to-apply-en')->assertSee('First <strong>step</strong>.', false)->assertSee('<h2>Second</h2>', false);
        $this->get('/articles')->assertSee('How to apply')->assertSee('First step.');
        $this->get('/')->assertSee('How to apply');

        $this->put('/articles/how-to-apply-en', ['title' => 'How to register', 'in_news_bar' => null] + self::FORM)->assertRedirect('/articles/how-to-apply-en');
        $this->get('/')->assertDontSee('How to register');

        $this->delete('/articles/how-to-apply-en')->assertRedirect('/articles');
        $this->assertSame(0, Article::count());
    }

    public function test_mistakes_are_refused(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        foreach (['locale' => 'de', 'title' => '', 'body' => ''] as $field => $value) {
            $this->post('/articles', [$field => $value] + self::FORM)->assertSessionHasErrors($field);
        }
        $this->assertSame(0, Article::count());
    }

    public function test_every_language_has_its_own_articles_and_news(): void
    {
        Article::factory()->create(['title' => 'English news', 'in_news_bar' => true, 'created_at' => now()->subDay()]);
        Article::factory()->create(['title' => 'Newer English news', 'in_news_bar' => true]);
        Article::factory()->create(['title' => 'Haber', 'locale' => 'tr', 'in_news_bar' => true]);
        Article::factory()->create(['title' => 'مقالة عن التسجيل', 'locale' => 'ar']);

        // The home page shows only the newest news.
        // تعرض الصفحة الرئيسية أحدث خبر فقط
        $this->get('/')->assertSee('Newer English news')->assertDontSee('>English news<', false)->assertDontSee('Haber');
        $this->get('/articles')->assertSee('English news')->assertDontSee('Haber');

        $this->get('/tr');
        $this->get('/')->assertSee('Haber')->assertDontSee('English news');

        $this->get('/ar');
        $this->get('/')->assertDontSee('class="news"', false);
        $this->get('/articles')->assertSee('مقالة عن التسجيل');
    }

    public function test_an_article_keeps_its_direction_in_every_language_of_the_site(): void
    {
        $article = Article::factory()->create(['title' => 'مقالة', 'locale' => 'ar']);

        $this->get("/articles/$article->slug")
            ->assertSee('<html lang="en" dir="ltr">', false)
            ->assertSee('<article lang="ar" dir="rtl">', false);
    }

    public function test_code_in_an_article_stays_text(): void
    {
        $article = Article::factory()->create(['body' => "<script>alert(1)</script>\n\n[press](javascript:alert(2))"]);

        $this->get("/articles/$article->slug")->assertDontSee('<script>alert(1)', false)->assertDontSee('javascript:alert(2)', false);
        $this->get('/articles')->assertDontSee('<script>alert(1)', false);
    }

    public function test_the_summary_is_the_first_paragraph(): void
    {
        $this->assertSame('Ben & "Jerry" go.', (new Article(['body' => "Ben & \"Jerry\"\ngo.\n\n## Later"]))->summary());

        $long = (new Article(['body' => str_repeat('universities ', 40)]))->summary();
        $this->assertStringEndsWith('universities…', $long);
        $this->assertLessThanOrEqual(181, mb_strlen($long));
    }
}
