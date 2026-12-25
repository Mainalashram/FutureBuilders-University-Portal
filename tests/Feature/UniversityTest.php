<?php

namespace Tests\Feature;

use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UniversityTest extends TestCase
{
    use RefreshDatabase;

    private const FORM = [
        'name' => 'Kütahya Dumlupınar Üniversitesi',
        'type' => 'state',
        'city' => 'Kütahya',
        'languages' => ['tr', 'en'],
        'accepts_yos' => '1',
        'requirements' => 'YÖS result',
        'details' => "First line\nSecond line",
        'registration_starts_on' => '2027-06-01',
        'registration_ends_on' => '2027-06-10',
        'results_on' => '2027-06-20',
        'admission_on' => '2027-07-01',
        'registration_link' => 'https://www.example.edu.tr/apply?a=1&b=2',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('uploads');
    }

    // ---- Who may do what ----
    // من يحق له ماذا

    public function test_only_an_administrator_can_add_change_or_delete(): void
    {
        $university = University::factory()->create();
        $requests = [
            ['get', '/universities/create'], ['post', '/universities'],
            ['get', "/universities/$university->slug/edit"], ['put', "/universities/$university->slug"], ['delete', "/universities/$university->slug"],
        ];

        foreach ($requests as [$method, $address]) {
            $this->$method($address)->assertRedirect('/login');
        }

        $this->actingAs(User::factory()->create());
        foreach ($requests as [$method, $address]) {
            $this->$method($address)->assertForbidden();
        }

        $this->get("/universities/$university->slug")->assertOk()->assertDontSee('/edit')->assertDontSee('>Delete<', false);
        $this->assertSame(1, University::count());
    }

    // ---- Adding, changing, deleting ----
    // الإضافة والتعديل والحذف

    public function test_a_new_university_is_saved_and_appears_in_the_list(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->get('/universities/create')->assertOk();
        $this->post('/universities', self::FORM)
            ->assertRedirect('/universities/kutahya-dumlupinar-universitesi')
            ->assertSessionHasNoErrors();

        // This is where the first version ended with an error page and an empty list.
        // هنا كانت النسخة الأولى تنتهي بصفحة خطأ وقائمة فارغة
        $this->get('/universities/kutahya-dumlupinar-universitesi')
            ->assertOk()
            ->assertSee('The university has been added.')
            ->assertSeeInOrder(['Turkish, English', 'YÖS exam', 'YÖS result', '01.06.2027', '10.06.2027', '20.06.2027', '01.07.2027'])
            ->assertSee('href="https://www.example.edu.tr/apply?a=1&amp;b=2"', false);
        foreach (['/universities', '/exams', '/exam_schedule'] as $list) {
            $this->get($list)->assertSee('Kütahya Dumlupınar Üniversitesi');
        }
        foreach (['/private_universities', '/sat'] as $list) {
            $this->get($list)->assertDontSee('Kütahya Dumlupınar Üniversitesi');
        }
    }

    public function test_a_university_can_be_changed_and_keeps_its_address(): void
    {
        $university = University::factory()->create(['name' => 'Eski Üniversitesi', 'accepts_sat' => true]);
        $this->actingAs(User::factory()->admin()->create());

        $this->get('/universities/eski-universitesi/edit')->assertOk()->assertSee('value="Eski Üniversitesi"', false);
        $this->put('/universities/eski-universitesi', ['type' => 'private'] + self::FORM)->assertRedirect('/universities/eski-universitesi');

        $university->refresh();
        $this->assertSame('Kütahya Dumlupınar Üniversitesi', $university->name);
        // A tick that was taken away is saved too.
        // إزالة علامة التحديد تُحفظ أيضًا
        $this->assertFalse($university->accepts_sat);
        $this->get('/private_universities')->assertSee('Kütahya Dumlupınar Üniversitesi');
    }

    public function test_a_university_can_be_deleted(): void
    {
        $university = University::factory()->private()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->delete("/universities/$university->slug")->assertRedirect('/private_universities');

        $this->assertModelMissing($university);
        $this->get("/universities/$university->slug")->assertNotFound();
    }

    public function test_two_universities_with_one_name_get_two_addresses(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->post('/universities', self::FORM);
        $this->post('/universities', self::FORM)->assertRedirect('/universities/kutahya-dumlupinar-universitesi-2');
        // This name would hide the empty form.
        // هذا الاسم كان سيحجب صفحة النموذج الفارغ
        $this->post('/universities', ['name' => 'Create'] + self::FORM)->assertRedirect('/universities/create-2');
        $this->post('/universities', ['name' => '???'] + self::FORM)->assertRedirect('/universities/university');
    }

    public function test_mistakes_are_refused(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        foreach ([
            'name' => '', 'type' => 'other', 'city' => '', 'languages' => ['xx'], 'registration_link' => 'javascript:alert(1)',
            'fees_link' => 'www.example.com', 'registration_ends_on' => '2027-05-01', 'results_on' => '2027-06-01',
            'admission_on' => 'tomorrow?', 'admission_within_hours' => 0,
        ] as $field => $value) {
            $this->post('/universities', [$field => $value] + self::FORM)->assertSessionHasErrors($field === 'languages' ? 'languages.0' : $field);
        }

        $this->assertSame(0, University::count());
        // After a mistake the ticks and texts are still in the form.
        // بعد الخطأ تبقى العلامات والنصوص في النموذج
        $html = $this->get('/universities/create')->assertSee('value="Kütahya Dumlupınar Üniversitesi"', false)->getContent();
        $this->assertMatchesRegularExpression('/id="accepts_yos"[^>]*checked/', $html);
        $this->assertMatchesRegularExpression('/id="languages-en"[^>]*checked/', $html);
        $this->assertDoesNotMatchRegularExpression('/id="languages-de"[^>]*checked/', $html);
    }

    // ---- Logos ----
    // الشعارات

    public function test_a_logo_is_saved_and_goes_with_its_university(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->post('/universities', ['logo' => $this->upload('my logo.png', self::picture())] + self::FORM)->assertSessionHasNoErrors();
        $university = University::sole();
        $first = str_replace('uploads/', '', $university->logo);
        Storage::disk('uploads')->assertExists($first);
        $this->get('/universities')->assertSee(asset($university->logo));

        // Saving without a new picture keeps the old one.
        // الحفظ دون صورة جديدة يُبقي القديمة
        $this->put("/universities/$university->slug", self::FORM);
        $this->assertSame("uploads/$first", $university->refresh()->logo);

        // A new picture takes the place of the old one.
        // الصورة الجديدة تأخذ مكان القديمة
        $this->put("/universities/$university->slug", ['logo' => $this->upload('new.png', self::picture())] + self::FORM);
        $second = str_replace('uploads/', '', $university->refresh()->logo);
        Storage::disk('uploads')->assertMissing($first);
        Storage::disk('uploads')->assertExists($second);

        $this->delete("/universities/$university->slug");
        Storage::disk('uploads')->assertMissing($second);
    }

    public function test_only_pictures_are_accepted_as_a_logo(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        foreach ([
            $this->upload('page.php', '<?php echo 1;'),
            $this->upload('logo.png', '<?php echo 1;'),
            $this->upload('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'),
            $this->upload('big.png', self::picture().str_repeat("\0", 3 * 1024 * 1024)),
        ] as $file) {
            $this->post('/universities', ['logo' => $file] + self::FORM)->assertSessionHasErrors('logo');
        }

        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_the_logos_of_the_project_are_never_deleted(): void
    {
        $university = University::factory()->create(['logo' => 'img/universities/istanbul.webp']);
        $university->delete();

        $this->assertFileExists(public_path('img/universities/istanbul.webp'));
    }

    // A real file. The sample files of Laravel would be judged by their name and not by what is inside.
    // ملف حقيقي، فالملفات التجريبية في لارافيل تُفحص باسمها وليس بمحتواها
    private function upload(string $name, string $content): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'logo');
        file_put_contents($path, $content);
        $this->beforeApplicationDestroyed(fn () => @unlink($path));

        return new UploadedFile($path, $name, test: true);
    }

    // The smallest possible PNG, so that the test needs no program for pictures.
    // أصغر صورة ممكنة، فلا يحتاج الاختبار إلى إضافة خاصة بالصور
    private static function picture(): string
    {
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    }

    // ---- Dates ----
    // المواعيد

    public function test_the_schedule_shows_the_next_registration_first(): void
    {
        $this->travelTo('2027-06-05');
        University::factory()->create(['name' => 'D no date', 'accepts_yos' => true]);
        University::factory()->create(['name' => 'C later', 'accepts_yos' => true, 'registration_starts_on' => '2027-07-01', 'registration_ends_on' => '2027-07-05']);
        University::factory()->create(['name' => 'B open', 'accepts_yos' => true, 'registration_starts_on' => '2027-06-01', 'registration_ends_on' => '2027-06-05']);
        University::factory()->create(['name' => 'A over', 'accepts_yos' => true, 'registration_starts_on' => '2027-05-01', 'registration_ends_on' => '2027-06-04']);
        University::factory()->create(['name' => 'E without YÖS', 'registration_starts_on' => '2027-06-02']);

        $this->get('/exam_schedule')
            ->assertSeeInOrder(['A over', 'Closed', 'B open', 'Open now', 'C later', 'Not open yet', 'D no date', 'Not entered'])
            ->assertDontSee('E without YÖS');
    }

    public function test_a_start_without_an_end_says_nothing_about_the_registration(): void
    {
        $university = University::factory()->create(['registration_starts_on' => '2023-07-13', 'admission_within_hours' => 24]);

        $this->assertNull($university->registrationStatus());
        $this->get("/universities/$university->slug")->assertSee('13.07.2023')->assertSee('within 24 hours')->assertDontSee('Open now')->assertDontSee('Closed');
    }

    // ---- What visitors see ----
    // ما يراه الزائر

    public function test_an_empty_list_says_so_and_a_long_one_has_pages(): void
    {
        $this->get('/universities')->assertSee('There are no universities in this list yet.');

        University::factory(13)->create();
        $this->get('/universities')->assertSee('?page=2')->assertSee('aria-current="page"', false);
        $this->assertSame(1, substr_count($this->get('/universities?page=2')->getContent(), 'class="card"'));
    }

    public function test_code_in_a_name_stays_text(): void
    {
        $university = University::factory()->create(['name' => '<script>alert(1)</script>', 'details' => '<b>x</b>', 'city' => '"><i>']);

        foreach (['/universities', "/universities/$university->slug"] as $page) {
            $this->get($page)->assertDontSee('<script>alert(1)', false)->assertDontSee('<b>x</b>', false)->assertDontSee('"><i>', false);
        }
    }
}
