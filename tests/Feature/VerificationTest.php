<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class VerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_unverified_users_receive_mail_and_cannot_access_either_page(): void
    {
        Notification::fake();
        $this->postJson('/register', ['email' => 'test@example.com', 'password' => 'test-password'])->assertOk();
        $user = User::sole();
        Notification::assertSentTo($user, VerifyEmail::class);
        $this->get('/account')->assertRedirect(route('verification.notice'));
        $this->get('/account/devices')->assertRedirect(route('verification.notice'));
        $this->postJson(route('verification.send'))->assertJsonPath('mode', 'resent');
        Notification::assertSentToTimes($user, VerifyEmail::class, 2);

        $this->get($this->link($user))->assertRedirect(route('devices'));
        $this->assertTrue($user->refresh()->hasVerifiedEmail());
    }

    public function test_another_browser_requires_the_correct_account_before_verification(): void
    {
        $user = User::factory()->unverified()->create();
        $url = $this->link($user);

        $this->get($url)->assertRedirect(route('home', ['auth' => 'login']));
        $this->postJson('/login', ['email' => $user->email, 'password' => 'password'])->assertJsonPath('redirect', $url);
        $this->get($url)->assertRedirect(route('account'));
        $this->assertTrue($user->refresh()->hasVerifiedEmail());
    }

    public function test_a_signed_link_cannot_verify_a_different_account(): void
    {
        $user = User::factory()->unverified()->create();
        $other = User::factory()->unverified()->create();
        $this->withoutVite()->actingAs($other)->get($this->link($user))->assertForbidden()->assertSeeText('Проверьте аккаунт');
        $this->assertFalse($user->refresh()->hasVerifiedEmail());
        $this->assertFalse($other->refresh()->hasVerifiedEmail());
    }

    public function test_expired_verification_link_offers_resend(): void
    {
        $user = User::factory()->unverified()->create();
        $url = $this->link($user);
        $this->travel(61)->minutes();

        $this->actingAs($user)->get($url)->assertRedirect(route('home', ['auth' => 'expired']));
        $this->assertFalse($user->refresh()->hasVerifiedEmail());
    }

    private function link(User $user): string
    {
        return (new VerifyEmail)->toMail($user)->viewData['url'];
    }
}
