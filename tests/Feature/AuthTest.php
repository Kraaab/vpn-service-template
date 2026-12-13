<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_stores_a_hash_and_normalizes_the_address(): void
    {
        $this->postJson('/register', ['email' => 'Test@example.com', 'password' => 'test-password'])->assertOk();

        $user = User::whereEmail('test@example.com')->sole();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('test-password', $user->password));
    }

    public function test_duplicate_email_and_short_password_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->postJson('/register', ['email' => $user->email, 'password' => 'short'])
            ->assertUnprocessable()->assertJsonValidationErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_devices_require_login_and_remain_the_destination_after_login(): void
    {
        $user = User::factory()->create();
        $this->get('/account/devices')->assertRedirect(route('home', ['auth' => 'login']));

        $this->postJson('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertJsonPath('redirect', route('devices'));
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect(route('home'));
        $this->get('/account')->assertRedirect(route('home', ['auth' => 'login']));
    }

    public function test_multibyte_password_is_not_silently_truncated(): void
    {
        $this->postJson('/register', ['email' => 'demo@example.com', 'password' => str_repeat('Я', 37)])
            ->assertJsonValidationErrors('password');
        $this->assertGuest();
    }

    public function test_repeated_unsuccessful_logins_are_throttled(): void
    {
        $credentials = ['email' => 'test@example.com', 'password' => 'wrong-password'];

        foreach (range(1, 5) as $attempt) {
            $this->postJson('/login', $credentials)->assertUnprocessable();
        }
        $this->postJson('/login', $credentials)->assertTooManyRequests();
        $this->assertGuest();
    }
}
