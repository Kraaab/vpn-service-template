<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuthenticatedSession;
use App\Services\OpenIdClient;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Throwable;

class SocialAuthController extends Controller
{
    public function start(Request $request, string $provider, OpenIdClient $client): RedirectResponse
    {
        if (! OpenIdClient::configured($provider)) {
            return $this->failed(__('Вход через :name пока не настроен. Используйте почту.', ['name' => ucfirst($provider)]));
        }

        $flow = [
            'provider' => $provider,
            'state' => Str::random(48),
            'nonce' => Str::random(48),
            'verifier' => Str::random(64),
            'expires' => now()->addMinutes(10)->timestamp,
        ];
        $request->session()->put('oidc', $flow);

        return redirect()->away($client->authorizationUrl($flow));
    }

    // Cross-site form_post cannot read our session. Pass a short-lived ticket to the same-site callback.
    public function relayApple(Request $request): RedirectResponse
    {
        $ticket = Str::random(48);
        $data = $request->only(['state', 'code']);
        if (is_string($data['state'] ?? null) && strlen($data['state']) === 48
            && is_string($data['code'] ?? null) && strlen($data['code']) <= 4096) {
            Cache::put('apple:'.$ticket, encrypt($data), 60);
        }

        return to_route('social.callback', ['provider' => 'apple', 'ticket' => $ticket], 303)
            ->header('Cache-Control', 'no-store');
    }

    public function callback(Request $request, string $provider, OpenIdClient $client): RedirectResponse
    {
        $flow = $request->session()->get('oidc');
        $failure = __('Не удалось войти. Повторите попытку или используйте почту.');
        if (! $flow || $flow['provider'] !== $provider || $flow['expires'] <= time() || ! OpenIdClient::configured($provider)) {
            return $this->failed($failure);
        }

        $data = $request->query();
        if ($provider === 'apple') {
            $ticket = $request->query('ticket');
            $payload = is_string($ticket) && preg_match('/^[a-zA-Z0-9]{48}$/D', $ticket) ? Cache::pull('apple:'.$ticket) : null;
            $data = $payload ? decrypt($payload) : [];
        }

        if (! is_string($data['state'] ?? null) || ! hash_equals($flow['state'], $data['state'])) {
            return $this->failed($failure);
        }

        $request->session()->forget('oidc');
        if (! is_string($data['code'] ?? null) || $data['code'] === '' || strlen($data['code']) > 4096) {
            return $this->failed($failure);
        }

        try {
            $identity = $client->identity($flow, $data['code']);
        } catch (Throwable) {
            // Provider exceptions can contain codes or tokens. Never expose their payloads.
            return $this->failed($failure);
        }

        $user = User::where('social_identity', $identity['identity'])->first();
        if (! $user) {
            // Never silently link a provider to an existing account by email.
            $user = new User;
            $user->forceFill([
                'social_identity' => $identity['identity'],
                'name' => Str::before($identity['email'], '@'),
                'email' => $identity['email'],
                'email_verified_at' => now(),
                'password' => Str::random(64),
            ]);
            try {
                $user->save();
            } catch (UniqueConstraintViolationException) {
                return $this->failed(__('Для этого адреса уже есть аккаунт. Войдите прежним способом.'));
            }
        }

        Auth::login($user);

        return AuthenticatedSession::finish($request);
    }

    private function failed(string $message): RedirectResponse
    {
        return to_route('home', ['auth' => 'login'])->with('social_error', $message);
    }
}
