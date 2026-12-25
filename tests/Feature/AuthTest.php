<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private const PERSON = [
        'name' => 'Lina',
        'surname' => 'Example',
        'email' => 'Lina@Example.com',
        'password' => 'a-good-password',
        'password_confirmation' => 'a-good-password',
        'birth_date' => '2004-05-06',
        'nationality' => 'Syria',
        'gender' => 'female',
    ];

    // ---- New account ----
    // حساب جديد

    public function test_a_new_account_is_saved_and_logged_in(): void
    {
        $this->post('/registration', self::PERSON)->assertRedirect('/')->assertSessionHas('status');

        $user = User::sole();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('lina@example.com', $user->email);
        $this->assertSame('2004-05-06', $user->birth_date->toDateString());
        $this->assertSame('Syria', $user->nationality);
        $this->assertSame('female', $user->gender->value);
        // Only the hash of the password is in the table.
        // في الجدول بصمة كلمة السر فقط
        $this->assertNotSame('a-good-password', $user->password);
        $this->assertTrue(Hash::check('a-good-password', $user->password));
    }

    public function test_the_optional_fields_can_stay_empty(): void
    {
        $this->post('/registration', ['birth_date' => '', 'nationality' => '', 'gender' => ''] + self::PERSON)->assertSessionHasNoErrors();

        $this->assertNull(User::sole()->gender);
    }

    public function test_nobody_can_make_themselves_an_administrator(): void
    {
        $this->post('/registration', ['is_admin' => 1] + self::PERSON);
        $this->assertFalse(User::sole()->refresh()->is_admin);

        $this->patch('/account', ['is_admin' => 1] + self::PERSON)->assertSessionHasNoErrors();
        $this->assertFalse(User::sole()->is_admin);
    }

    public function test_wrong_details_make_no_account(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        foreach ([
            'name' => '', 'surname' => '', 'email' => 'no address', 'password' => 'short', 'gender' => 'x',
            'birth_date' => now()->addDay()->toDateString(), 'nationality' => str_repeat('x', 61),
        ] as $field => $value) {
            $this->post('/registration', [$field => $value] + self::PERSON)->assertSessionHasErrors($field);
        }

        $this->post('/registration', ['email' => 'TAKEN@example.com'] + self::PERSON)->assertSessionHasErrors('email');
        $this->post('/registration', ['password_confirmation' => 'something else'] + self::PERSON)->assertSessionHasErrors('password');
        $this->assertGuest();
        $this->assertSame(1, User::count());
    }

    public function test_what_was_typed_stays_in_the_form_but_never_the_password(): void
    {
        $this->from('/registration')->post('/registration', ['email' => 'no address'] + self::PERSON);

        $this->get('/registration')
            ->assertSee('value="Lina"', false)
            ->assertSee('aria-invalid="true"', false)
            ->assertDontSee('a-good-password');
    }

    // ---- Login and logout ----
    // الدخول والخروج

    public function test_login_and_logout(): void
    {
        $user = User::factory()->create(['email' => 'lina@example.com', 'password' => 'a-good-password']);

        $this->post('/login', ['email' => ' Lina@Example.com ', 'password' => 'a-good-password'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
        $this->get('/')->assertSee('My account')->assertDontSee('>Log in<', false);

        $this->get('/tr');
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        // The chosen language stays after the logout.
        // تبقى اللغة المختارة بعد الخروج
        $this->get('/')->assertSee('Giriş yap');
    }

    public function test_after_the_login_the_visitor_reaches_the_page_they_wanted(): void
    {
        User::factory()->create(['email' => 'lina@example.com', 'password' => 'a-good-password']);

        $this->get('/account')->assertRedirect('/login');
        $this->post('/login', ['email' => 'lina@example.com', 'password' => 'a-good-password'])->assertRedirect('/account');
    }

    public function test_a_wrong_password_and_an_unknown_address_get_the_same_answer(): void
    {
        User::factory()->create(['email' => 'lina@example.com']);

        $this->post('/login', ['email' => 'lina@example.com', 'password' => 'wrong'])->assertSessionHasErrors(['email' => __('auth.failed')]);
        $this->post('/login', ['email' => 'nobody@example.com', 'password' => 'wrong'])->assertSessionHasErrors(['email' => __('auth.failed')]);
        $this->assertGuest();
    }

    public function test_the_login_stops_after_five_wrong_passwords(): void
    {
        User::factory()->create(['email' => 'lina@example.com', 'password' => 'a-good-password']);

        foreach (range(1, 5) as $try) {
            $this->post('/login', ['email' => 'lina@example.com', 'password' => 'wrong']);
        }

        $this->post('/login', ['email' => 'lina@example.com', 'password' => 'a-good-password'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->post('/login', ['email' => 'lina@example.com', 'password' => 'a-good-password'])->assertSessionHasNoErrors();
        $this->assertAuthenticated();
    }

    public function test_a_person_who_is_logged_in_does_not_see_the_login_page(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['/login', '/registration', '/reset_password'] as $page) {
            $this->get($page)->assertRedirect('/');
        }
    }

    // ---- New password by e-mail ----
    // كلمة سر جديدة عبر البريد

    public function test_the_link_in_the_e_mail_sets_a_new_password(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'lina@example.com']);

        $this->from('/reset_password')->post('/reset_password', ['email' => 'Lina@example.com'])->assertRedirect('/reset_password')->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $mail) use ($user, &$token) {
            $token = $mail->token;
            $html = $mail->toMail($user)->render();

            return str_contains($html, e(route('password.reset', ['token' => $token, 'email' => $user->email]))) && str_contains($html, $user->name);
        });

        $this->get("/reset_password/$token?email=lina@example.com")->assertOk()->assertSee('value="lina@example.com"', false);
        $new = ['token' => $token, 'email' => 'lina@example.com', 'password' => 'another-password', 'password_confirmation' => 'another-password'];
        $this->post('/new_password', $new)->assertRedirect('/login')->assertSessionHas('status');
        $this->assertTrue(Hash::check('another-password', $user->refresh()->password));

        // The link works only once.
        // يعمل الرابط مرة واحدة فقط
        $this->post('/new_password', $new)->assertSessionHasErrors('email');
    }

    public function test_the_e_mail_is_written_in_the_language_of_the_page(): void
    {
        foreach (['tr' => 'Yeni şifre belirle', 'ar' => 'اختيار كلمة سر جديدة'] as $locale => $button) {
            app()->setLocale($locale);
            $html = (new ResetPassword('token'))->toMail(User::factory()->make())->render();

            $this->assertStringContainsString($button, $html);
            $this->assertStringContainsString($locale === 'ar' ? 'dir="rtl"' : 'dir="ltr"', $html);
        }
    }

    public function test_an_old_or_wrong_link_changes_nothing(): void
    {
        $user = User::factory()->create(['email' => 'lina@example.com', 'password' => 'a-good-password']);
        $token = Password::createToken($user);
        $new = ['token' => $token, 'email' => 'lina@example.com', 'password' => 'another-password', 'password_confirmation' => 'another-password'];

        $this->post('/new_password', ['token' => 'wrong'] + $new)->assertSessionHasErrors(['email' => __('passwords.token')]);
        $this->post('/new_password', ['email' => 'nobody@example.com'] + $new)->assertSessionHasErrors(['email' => __('passwords.token')]);
        $this->travel(61)->minutes();
        $this->post('/new_password', $new)->assertSessionHasErrors(['email' => __('passwords.token')]);

        $this->assertTrue(Hash::check('a-good-password', $user->refresh()->password));
    }

    public function test_the_page_does_not_tell_who_has_an_account(): void
    {
        Notification::fake();
        User::factory()->create(['email' => 'lina@example.com']);

        $known = $this->post('/reset_password', ['email' => 'lina@example.com'])->assertSessionHasNoErrors();
        $answer = session('status');
        $unknown = $this->post('/reset_password', ['email' => 'nobody@example.com'])->assertSessionHasNoErrors();

        $this->assertSame($answer, session('status'));
        $this->assertSame($known->headers->get('Location'), $unknown->headers->get('Location'));
        Notification::assertCount(1);
    }
}
