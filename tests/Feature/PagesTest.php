<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Message;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public static function languages(): array
    {
        return ['English' => ['en', 'ltr'], 'Turkish' => ['tr', 'ltr'], 'Arabic' => ['ar', 'rtl']];
    }

    #[DataProvider('languages')]
    public function test_every_public_page_opens_in_every_language(string $locale, string $direction): void
    {
        $this->seed();

        $pages = [
            '/', '/aboutUs', '/universities', '/private_universities', '/exams', '/sat', '/exam_schedule', '/articles',
            '/login', '/registration', '/reset_password', '/reset_password/some-token?email=somebody@example.com',
            ...University::pluck('slug')->map(fn ($slug) => "/universities/$slug"),
            ...Article::pluck('slug')->map(fn ($slug) => "/articles/$slug"),
        ];

        $this->checkPages($pages, $locale, $direction);
    }

    #[DataProvider('languages')]
    public function test_every_page_behind_the_login_opens_in_every_language(string $locale, string $direction): void
    {
        $university = University::factory()->create(['accepts_yos' => true]);
        $article = Article::factory()->create(['locale' => $locale, 'in_news_bar' => true]);
        Message::factory(2)->create();
        $this->actingAs(User::factory()->admin()->create());

        $this->checkPages([
            '/', '/account', '/messages', '/universities', '/articles',
            '/universities/create', "/universities/$university->slug", "/universities/$university->slug/edit",
            '/articles/create', "/articles/$article->slug", "/articles/$article->slug/edit",
        ], $locale, $direction);
    }

    private function checkPages(array $pages, string $locale, string $direction): void
    {
        foreach ($pages as $page) {
            $html = $this->withSession(['locale' => $locale])->get($page)->assertOk()->getContent();

            $this->assertStringContainsString("<html lang=\"$locale\" dir=\"$direction\">", $html, $page);
            // The line that makes the page fit on a phone.
            // السطر الذي يجعل الصفحة تناسب الهاتف
            $this->assertSame(1, substr_count($html, '<meta name="viewport" content="width=device-width, initial-scale=1">'), $page);
            $this->assertSame(1, substr_count($html, '<h1'), "$page needs exactly one main heading");
            // A text without a translation would show its key.
            // النص الذي لا ترجمة له يظهر كمفتاح
            $this->assertDoesNotMatchRegularExpression('/\b(site|pagination|validation|auth|passwords)\.[a-z_]+/', strip_tags($html), $page);
            // A part of the page that was not put together would show its own name.
            // جزء الصفحة الذي لم يُركّب يظهر باسمه
            $this->assertDoesNotMatchRegularExpression('/<\/?x-|\{\{|@(if|foreach|csrf|can)\b/', $html, $page);
            // Two elements with one id confuse the labels of a form.
            // عنصران بالمعرّف نفسه يخلطان أسماء الحقول
            preg_match_all('/ id="([^"]+)"/', $html, $ids);
            $this->assertSame(array_unique($ids[1]), $ids[1], $page);
            preg_match_all('/<label[^>]* for="([^"]+)"/', $html, $labels);
            $this->assertSame([], array_diff($labels[1], $ids[1]), $page);
        }
    }

    #[DataProvider('languages')]
    public function test_a_wrong_address_shows_the_page_of_the_site(string $locale): void
    {
        foreach (['/nothing-here', '/universities/nothing-here', '/articles/nothing-here', '/a/b/c'] as $page) {
            $this->withSession(['locale' => $locale])->get($page)
                ->assertNotFound()
                ->assertSee(__('site.errors.404', [], $locale)[0])
                ->assertSee('<meta name="viewport"', false);
        }
    }

    public function test_every_link_of_the_menu_leads_to_a_page(): void
    {
        $this->seed();

        preg_match_all('/<a [^>]*href="([^"#]+)"/', $this->get('/')->getContent(), $links);
        $own = array_unique(array_filter($links[1], fn ($link) => str_starts_with($link, url('/'))));

        $this->assertGreaterThan(10, count($own));
        foreach ($own as $link) {
            $answer = $this->get($link);
            $this->assertContains($answer->status(), [200, 302], $link);
        }
    }

    public function test_the_old_address_of_the_home_page_still_works(): void
    {
        $this->get('/home')->assertRedirect('/');
    }

    public function test_every_picture_of_the_pages_is_there(): void
    {
        $this->seed();

        foreach (['/', '/universities', '/private_universities'] as $page) {
            preg_match_all('/<img[^>]+src="([^"]+)"/', $this->get($page)->getContent(), $pictures);

            $this->assertNotEmpty($pictures[1]);
            foreach ($pictures[1] as $picture) {
                $this->assertFileExists(public_path(ltrim(parse_url($picture, PHP_URL_PATH), '/')));
            }
        }
    }
}
