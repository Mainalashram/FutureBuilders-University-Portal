<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Tests\TestCase;

class LanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_list_changes_the_language_and_stays_on_the_page(): void
    {
        $this->get('/aboutUs')->assertSee('About us');

        $this->get('/tr')->assertRedirect('/aboutUs');
        $this->get('/aboutUs')->assertSee('Hakkımızda')->assertSee('<html lang="tr" dir="ltr">', false);

        $this->get('/ar')->assertRedirect('/aboutUs');
        $this->get('/aboutUs')->assertSee('لماذا أُنشئت المنصة؟')->assertSee('<html lang="ar" dir="rtl">', false);
        $this->get('/universities')->assertSee('الجامعات الحكومية');
    }

    public function test_the_page_keeps_its_place_in_a_list(): void
    {
        $this->get('/universities?page=2');

        $this->get('/tr')->assertRedirect('/universities?page=2');
    }

    public function test_an_address_that_is_opened_directly_leads_to_the_home_page(): void
    {
        $this->get('/ar')->assertRedirect('/');
        $this->get('/en')->assertRedirect('/');
        $this->get('/en')->assertRedirect('/');
    }

    public function test_a_file_that_the_browser_asks_for_by_itself_does_not_count_as_a_page(): void
    {
        $this->get('/aboutUs');
        $this->get('/.well-known/something.json')->assertNotFound();

        $this->get('/tr', ['Referer' => url('/aboutUs')])->assertRedirect('/aboutUs');
    }

    public function test_the_list_never_leads_to_another_site(): void
    {
        foreach (['https://example.com/', url('/').'.example.com/', url('/').'@example.com'] as $other) {
            $this->get('/tr', ['Referer' => $other])->assertRedirect('/');
        }
    }

    public function test_the_first_visit_follows_the_language_of_the_browser(): void
    {
        $this->get('/', ['Accept-Language' => 'ar-SY,ar;q=0.9,en;q=0.5'])->assertSee('lang="ar"', false);
        $this->flushSession();
        $this->get('/', ['Accept-Language' => 'tr-TR,tr;q=0.9'])->assertSee('<html lang="tr"', false);
        $this->flushSession();
        $this->get('/', ['Accept-Language' => 'ja,de;q=0.8'])->assertSee('<html lang="en"', false);
    }

    public function test_an_unknown_language_does_not_exist(): void
    {
        $this->get('/de')->assertNotFound();
    }

    public function test_the_three_languages_have_the_same_texts(): void
    {
        foreach (['site', 'cities', 'auth', 'passwords', 'pagination'] as $file) {
            $english = Arr::dot(require lang_path("en/$file.php"));

            foreach (['tr', 'ar'] as $locale) {
                $texts = Arr::dot(require lang_path("$locale/$file.php"));

                $this->assertSame(array_keys($english), array_keys($texts), "$locale/$file.php");
                foreach ($texts as $key => $text) {
                    $this->assertNotSame('', trim($text), "$locale/$file.php: $key");
                    // A word like :name has to be there in every language, otherwise the page shows it wrongly.
                    // يجب أن تكون الكلمة التي تُستبدل موجودة في كل لغة، وإلا ظهرت الصفحة بشكل خاطئ
                    $this->assertSame($this->placeholders($english[$key]), $this->placeholders($text), "$locale/$file.php: $key");
                }
            }
        }
    }

    public function test_the_mistakes_in_forms_are_translated_for_every_rule_and_field(): void
    {
        $turkish = Arr::dot(require lang_path('tr/validation.php'));
        $arabic = Arr::dot(require lang_path('ar/validation.php'));
        $fields = array_keys((require lang_path('en/validation.php'))['attributes']);

        $this->assertSame(array_keys($turkish), array_keys($arabic));
        $this->assertSame($fields, array_keys((require lang_path('tr/validation.php'))['attributes']));

        // A rule that is used in a form but has no text in Turkish would be shown in English.
        // القاعدة المستخدمة في نموذج دون نص تركي تظهر بالإنجليزية
        foreach (['/login', '/registration', '/messages'] as $form) {
            $this->withSession(['locale' => 'ar'])->post($form, ['email' => 'x', 'birth_date' => 'x', 'gender' => 'x']);
            foreach (session('errors')->all() as $mistake) {
                $this->assertMatchesRegularExpression('/\p{Arabic}/u', $mistake);
                $this->assertStringNotContainsString(':attribute', $mistake);
            }
            $this->flushSession();
        }
    }

    private function placeholders(string $text): array
    {
        preg_match_all('/:[a-z]+/', $text, $found);
        sort($found[0]);

        return $found[0];
    }
}
