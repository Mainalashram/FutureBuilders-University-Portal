<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_a_person_who_is_logged_in_has_an_account_page(): void
    {
        $this->get('/account')->assertRedirect('/login');
        $this->patch('/account')->assertRedirect('/login');
        $this->put('/password')->assertRedirect('/login');
        $this->delete('/account')->assertRedirect('/login');
    }

    public function test_the_details_can_be_changed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/account')->assertOk()->assertSee('value="'.e($user->email).'"', false);
        $this->patch('/account', ['name' => 'New', 'surname' => 'Name', 'email' => 'new@example.com', 'gender' => ''])
            ->assertRedirect('/account')->assertSessionHasNoErrors();

        $this->assertSame(['New', 'Name', 'new@example.com', null], array_values($user->refresh()->only('name', 'surname', 'email', 'gender')));
        // Saving again with the own address is no conflict.
        // الحفظ مرة أخرى بالعنوان نفسه ليس تعارضًا
        $this->patch('/account', ['name' => 'New', 'surname' => 'Name', 'email' => 'new@example.com'])->assertSessionHasNoErrors();
    }

    public function test_the_address_of_another_account_is_refused(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->actingAs(User::factory()->create())
            ->patch('/account', ['name' => 'A', 'surname' => 'B', 'email' => 'taken@example.com'])
            ->assertSessionHasErrors('email');
    }

    public function test_a_new_password_needs_the_current_one(): void
    {
        $user = User::factory()->create(['password' => 'a-good-password']);
        $new = ['password' => 'another-password', 'password_confirmation' => 'another-password'];

        $this->actingAs($user)->put('/password', ['current_password' => 'wrong'] + $new)->assertSessionHasErrorsIn('password', 'current_password');
        $this->assertTrue(Hash::check('a-good-password', $user->refresh()->password));

        $this->put('/password', ['current_password' => 'a-good-password'] + $new)->assertSessionHasNoErrors()->assertRedirect('/account');
        $this->assertTrue(Hash::check('another-password', $user->refresh()->password));
    }

    public function test_a_changed_password_ends_the_sessions_on_other_computers(): void
    {
        $user = User::factory()->create(['email' => 'lina@example.com', 'password' => 'a-good-password']);
        $this->post('/login', ['email' => 'lina@example.com', 'password' => 'a-good-password']);
        $this->get('/account')->assertOk();

        // On another computer the password is changed.
        // على حاسوب آخر تتغير كلمة السر
        $user->forceFill(['password' => 'another-password'])->save();
        $this->app['auth']->forgetGuards();

        $this->get('/account')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_the_own_session_stays_after_a_new_password(): void
    {
        User::factory()->create(['email' => 'lina@example.com', 'password' => 'a-good-password']);
        $this->post('/login', ['email' => 'lina@example.com', 'password' => 'a-good-password']);
        $this->get('/account')->assertOk();
        $this->put('/password', ['current_password' => 'a-good-password', 'password' => 'another-password', 'password_confirmation' => 'another-password']);
        $this->app['auth']->forgetGuards();

        $this->get('/account')->assertOk();
    }

    public function test_an_account_is_deleted_only_with_the_password(): void
    {
        $user = User::factory()->create(['password' => 'a-good-password']);

        $this->actingAs($user)->delete('/account', ['password' => 'wrong'])->assertSessionHasErrorsIn('deletion', 'password');
        $this->assertModelExists($user);

        $this->delete('/account', ['password' => 'a-good-password'])->assertRedirect('/')->assertSessionHas('status');
        $this->assertModelMissing($user);
        $this->assertGuest();
    }

    public function test_the_command_makes_an_administrator(): void
    {
        $user = User::factory()->create(['email' => 'lina@example.com']);

        $this->artisan('user:admin', ['email' => 'Lina@example.com'])->assertSuccessful();
        $this->assertTrue($user->refresh()->is_admin);

        $this->artisan('user:admin', ['email' => 'lina@example.com', '--remove' => true])->assertSuccessful();
        $this->assertFalse($user->refresh()->is_admin);

        $this->artisan('user:admin', ['email' => 'nobody@example.com'])->assertFailed();
    }
}
