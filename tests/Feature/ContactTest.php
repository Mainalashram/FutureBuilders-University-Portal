<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    private const MESSAGE = [
        'name' => 'Lina',
        'email' => 'lina@example.com',
        'subject' => 'A question about YÖS',
        'message' => "Hello,\nwhen does the registration start?",
    ];

    public function test_a_message_arrives_and_the_visitor_is_told_so(): void
    {
        $this->post('/messages', self::MESSAGE)->assertRedirect('/#contact');
        $this->get('/')->assertSee('Thank you, your message has reached us.');

        $message = Message::sole();
        $this->assertSame(self::MESSAGE['message'], $message->body);

        $this->actingAs(User::factory()->admin()->create())->get('/messages')
            ->assertSee('A question about YÖS')
            ->assertSee('when does the registration start?')
            ->assertSee('Messages (1)');
    }

    public function test_a_form_with_mistakes_is_not_saved_and_keeps_what_was_typed(): void
    {
        foreach (array_keys(self::MESSAGE) as $field) {
            $this->post('/messages', [$field => ''] + self::MESSAGE)->assertRedirect('/#contact')->assertSessionHasErrors($field);
        }

        $this->get('/')->assertSee('The message field is required.')->assertSee('A question about YÖS');
        $this->post('/messages', ['email' => 'no address'] + self::MESSAGE)->assertSessionHasErrors('email');
        $this->assertSame(0, Message::count());
    }

    public function test_nobody_can_send_messages_without_end(): void
    {
        foreach (range(1, 10) as $n) {
            $this->post('/messages', self::MESSAGE)->assertRedirect();
        }

        $this->post('/messages', self::MESSAGE)->assertStatus(429)->assertSee('Too many attempts');
        $this->assertSame(10, Message::count());
    }

    public function test_only_an_administrator_reads_messages(): void
    {
        $message = Message::factory()->create();

        $this->get('/messages')->assertRedirect('/login');
        $this->delete("/messages/$message->id")->assertRedirect('/login');

        $this->actingAs(User::factory()->create());
        $this->get('/messages')->assertForbidden()->assertSee('This page is for administrators only');
        $this->patch("/messages/$message->id")->assertForbidden();
        $this->delete("/messages/$message->id")->assertForbidden();
        $this->get('/')->assertDontSee('href="'.url('/messages').'"', false)->assertDontSee('Manage');
        $this->assertModelExists($message);
    }

    public function test_an_administrator_marks_and_deletes_a_message(): void
    {
        $message = Message::factory()->create();
        $this->actingAs(User::factory()->admin()->create());

        $this->from('/messages')->patch("/messages/$message->id")->assertRedirect('/messages');
        $this->assertNotNull($message->refresh()->read_at);
        $this->get('/')->assertDontSee('Messages (');

        $this->patch("/messages/$message->id");
        $this->assertNull($message->refresh()->read_at);

        $this->delete("/messages/$message->id")->assertRedirect('/messages');
        $this->assertModelMissing($message);
    }

    public function test_code_in_a_message_stays_text(): void
    {
        Message::factory()->create(['subject' => '<script>alert(1)</script>', 'body' => '<img src=x onerror=alert(2)>', 'email' => 'a?bcc=b@example.com']);

        $this->actingAs(User::factory()->admin()->create())->get('/messages')
            ->assertDontSee('<script>alert(1)', false)
            ->assertDontSee('<img src=x', false)
            ->assertSee('mailto:a%3Fbcc%3Db%40example.com', false);
    }
}
