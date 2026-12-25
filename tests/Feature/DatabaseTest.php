<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseTest extends TestCase
{
    // These tests change the tables themselves, so every one of them starts with new ones.
    // تغيّر هذه الاختبارات الجداول نفسها، لذلك يبدأ كل اختبار بجداول جديدة
    use DatabaseMigrations;

    public function test_the_new_table_keeps_the_universities_of_an_installed_copy(): void
    {
        $migration = require database_path('migrations/2026_12_26_000002_rebuild_universities_table.php');
        $migration->down();
        $this->assertTrue(Schema::hasColumn('universities', 'seat_link'));

        DB::table('universities')->insert([
            'id' => 7,
            'logo' => '1704045600.png',
            'university_name' => "Eski Üniversitesi\nA text about it",
            'start_of_registration' => '13.07.2023 - 20.07.2023',
            'registration_requirements' => 'YÖS',
            'registration_link' => 'https://www.example.edu.tr',
            'created_at' => '2023-12-31 10:00:00',
        ]);
        // Arabic letters must not be cut into pieces at a line break.
        // يجب ألا تنقطع الحروف العربية عند نهاية السطر
        DB::table('universities')->insert(['university_name' => "نص عن جامعة\nسطر ثانٍ", 'start_of_registration' => 'x', 'registration_requirements' => 'y']);
        $migration->up();

        $this->assertSame('نص عن جامعة', University::find(8)->name);
        $university = University::find(7);
        $this->assertSame(7, $university->id);
        $this->assertSame('eski-universitesi-7', $university->slug);
        $this->assertSame('Eski Üniversitesi', $university->name);
        $this->assertSame("A text about it\n\n13.07.2023 - 20.07.2023", $university->details);
        $this->assertSame('YÖS', $university->requirements);
        $this->assertSame('images/1704045600.png', $university->logo);
        $this->assertSame('https://www.example.edu.tr', $university->registration_link);
        $this->assertSame('2023-12-31', $university->created_at->toDateString());

        // The way back keeps it too.
        // والرجوع يحافظ عليها أيضًا
        $migration->down();
        $this->assertSame(['Eski Üniversitesi', 'نص عن جامعة'], DB::table('universities')->orderBy('id')->pluck('university_name')->all());
        $migration->up();
    }

    public function test_the_sample_data_can_be_filled_in_twice(): void
    {
        $this->seed();
        $this->seed();

        $this->assertSame(10, University::count());
        $this->assertSame(4 * count(config('app.locales')), Article::count());
        University::each(fn ($university) => $this->assertFileExists(public_path($university->logo)));
        // Outside the computer of a developer there are no sample accounts.
        // خارج حاسوب المطوّر لا توجد حسابات تجريبية
        $this->assertSame(0, User::count());
    }

    public function test_the_links_in_the_sample_articles_lead_to_pages(): void
    {
        $this->seed();

        foreach (Article::all() as $article) {
            preg_match_all('/\]\((\/[^)]+)\)/', $article->body, $links);
            $this->assertNotEmpty($links[1], $article->title);
            foreach ($links[1] as $link) {
                $this->get($link)->assertOk();
            }
        }
    }
}
