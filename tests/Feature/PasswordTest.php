<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_request_returns_the_same_response_for_unknown_addresses(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        foreach ([$user->email, 'unknown@example.com'] as $email) {
            $this->postJson('/forgot-password', compact('email'))->assertExactJson(['mode' => 'sent']);
        }
        Notification::assertSentTo($user, ResetPassword::class);
        Notification::assertCount(1);
    }

    public function test_password_confirmation_is_required_and_link_can_be_used_only_once(): void
    {
        $user = User::factory()->create();
        $url = $this->link($user);
        $this->get($url)->assertRedirect(route('home', ['auth' => 'reset']));

        $this->postJson('/reset-password', ['reset_id' => session('reset.id'), 'password' => 'test-change', 'password_confirmation' => 'different'])
            ->assertJsonValidationErrors('password_confirmation');
        $this->postJson('/reset-password', ['reset_id' => session('reset.id'), 'password' => 'test-change', 'password_confirmation' => 'test-change'])
            ->assertJsonPath('redirect', route('home', ['auth' => 'done']));
        $this->assertTrue(Hash::check('test-change', $user->refresh()->password));
        $this->get($url)->assertRedirect(route('home', ['auth' => 'invalid']));
        $this->postJson('/login', ['email' => $user->email, 'password' => 'password'])->assertUnprocessable();
    }

    public function test_a_link_that_expires_while_the_form_is_open_is_rejected(): void
    {
        $user = User::factory()->create();
        $url = $this->link($user);
        $this->get($url);
        $this->travel(61)->minutes();

        $this->get($url)->assertRedirect(route('home', ['auth' => 'invalid']));
        $this->postJson('/reset-password', ['reset_id' => session('reset.id'), 'password' => 'test-change', 'password_confirmation' => 'test-change'])
            ->assertJsonPath('mode', 'invalid');
        $this->assertTrue(Hash::check('password', $user->refresh()->password));
    }

    public function test_a_reset_form_from_another_tab_cannot_change_the_wrong_account(): void
    {
        $first = User::factory()->create();
        $second = User::factory()->create();
        $this->get($this->link($first));
        $id = session('reset.id');
        $this->get($this->link($second));

        $this->postJson('/reset-password', ['reset_id' => $id, 'password' => 'test-change', 'password_confirmation' => 'test-change'])
            ->assertJsonPath('mode', 'invalid');
        $this->assertTrue(Hash::check('password', $second->refresh()->password));
    }

    private function link(User $user): string
    {
        return (new ResetPassword(Password::createToken($user)))->toMail($user)->viewData['url'];
    }
}
