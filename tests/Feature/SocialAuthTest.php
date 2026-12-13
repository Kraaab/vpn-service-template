<?php

namespace Tests\Feature;

use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SocialAuthTest extends TestCase
{
    use RefreshDatabase;

    private function begin(string $provider): array
    {
        config(["services.$provider.client_id" => 'sample-client', "services.$provider.client_secret" => 'sample-secret']);
        $start = $this->get("/auth/$provider")->assertRedirect();
        parse_str(parse_url($start->headers->get('Location'), PHP_URL_QUERY), $params);
        $this->assertSame(route('social.callback', $provider), $params['redirect_uri']);
        $this->assertSame('sample-client', $params['client_id']);
        $this->assertArrayNotHasKey('client_secret', $params);
        $this->assertSame('code', $params['response_type']);

        return $params;
    }

    private function mockProvider(string $provider, array $params, array $override = []): void
    {
        $key = openssl_pkey_new(['private_key_type' => OPENSSL_KEYTYPE_RSA, 'private_key_bits' => 2048]);
        $rsa = openssl_pkey_get_details($key)['rsa'];
        $jwt = JWT::encode(array_replace([
            'iss' => config("services.$provider.issuers.0"),
            'aud' => 'sample-client', 'sub' => 'subject', 'nonce' => $params['nonce'],
            'iat' => time(), 'exp' => time() + 300, 'email' => 'person@example.org',
            'email_verified' => $provider === 'apple' ? 'true' : true,
        ], $override), $key, 'RS256', 'test-key');
        if (isset($override['invalid_signature'])) {
            $parts = explode('.', $jwt);
            $parts[2][0] = $parts[2][0] === 'a' ? 'b' : 'a';
            $jwt = implode('.', $parts);
        }

        Http::preventStrayRequests();
        Http::fake([
            config("services.$provider.token") => Http::response(['id_token' => $jwt]),
            config("services.$provider.keys") => Http::response(['keys' => [[
                'kty' => 'RSA', 'kid' => 'test-key', 'use' => 'sig', 'alg' => 'RS256',
                'n' => JWT::urlsafeB64Encode($rsa['n']), 'e' => JWT::urlsafeB64Encode($rsa['e']),
            ]]]),
        ]);
    }

    public function test_google_uses_pkce_and_signs_in_with_a_verified_email(): void
    {
        $params = $this->begin('google');
        $this->mockProvider('google', $params);
        $this->get('/auth/google/callback?code=example&state='.$params['state'])->assertRedirect(route('account'));
        Http::assertSent(fn ($request) => $request->method() === 'POST'
            && JWT::urlsafeB64Encode(hash('sha256', $request['code_verifier'], true)) === $params['code_challenge']);
        $this->assertAuthenticated();
        $this->assertTrue(User::sole()->hasVerifiedEmail());
        $this->withoutVite()->get('/account')->assertOk();
    }

    public function test_apple_form_post_uses_a_ticket_and_recognizes_an_existing_identity(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['social_identity' => hash('sha256', 'apple:subject')])->save();
        $params = $this->begin('apple');
        $this->assertSame('form_post', $params['response_mode']);
        $this->mockProvider('apple', $params);
        $relay = $this->post('/auth/apple/callback', ['code' => 'example', 'state' => $params['state']])
            ->assertStatus(303)->assertCookieMissing(config('session.cookie'));
        $location = $relay->headers->get('Location');
        $this->assertStringNotContainsString('example', $location);
        $this->get($location)->assertRedirect(route('account'));
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_missing_credentials_and_mismatched_state_never_contact_a_provider(): void
    {
        Http::fake();
        config(['services.apple.client_id' => null]);
        $this->get('/auth/apple')->assertSessionHas('social_error');
        $this->begin('google');
        $this->get('/auth/google/callback?code=example&state=bad')->assertSessionHas('social_error');
        Http::assertNothingSent();
        $this->assertGuest();
    }

    public function test_same_email_cannot_take_over_a_password_account(): void
    {
        User::factory()->create(['email' => 'person@example.org']);
        $params = $this->begin('google');
        $this->mockProvider('google', $params);
        $this->get('/auth/google/callback?code=example&state='.$params['state'])->assertSessionHas('social_error');
        $this->assertGuest();
        $this->assertNull(User::sole()->social_identity);
    }

    public static function invalidClaims(): array
    {
        return [
            'nonce' => [['nonce' => 'bad']], 'audience' => [['aud' => 'bad']], 'issuer' => [['iss' => 'bad']],
            'unverified' => [['email_verified' => 'false']], 'expired' => [['exp' => 1]], 'signature' => [['invalid_signature' => true]],
        ];
    }

    #[DataProvider('invalidClaims')]
    public function test_rejects_bad_tokens_and_consumes_state(array $override): void
    {
        $params = $this->begin('google');
        $this->mockProvider('google', $params, $override);
        $this->get('/auth/google/callback?code=example&state='.$params['state'])
            ->assertSessionHas('social_error')->assertSessionMissing('oidc');
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }
}
