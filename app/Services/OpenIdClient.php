<?php

namespace App\Services;

use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Http;
use UnexpectedValueException;

class OpenIdClient
{
    public static function configured(string $provider): bool
    {
        return filled(config("services.$provider.client_id")) && filled(config("services.$provider.client_secret"));
    }

    /** @param array{provider:string,state:string,nonce:string,verifier:string,expires:int} $flow */
    public function authorizationUrl(array $flow): string
    {
        $provider = $flow['provider'];
        $client = config("services.$provider");
        $extra = $provider === 'apple'
            ? ['scope' => 'email', 'response_mode' => 'form_post']
            : ['scope' => 'openid email', 'code_challenge_method' => 'S256',
                'code_challenge' => JWT::urlsafeB64Encode(hash('sha256', $flow['verifier'], true))];

        return $client['authorize'].'?'.http_build_query([
            'client_id' => $client['client_id'],
            'redirect_uri' => route('social.callback', $provider),
            'response_type' => 'code',
            'state' => $flow['state'],
            'nonce' => $flow['nonce'],
            ...$extra,
        ], '', '&', PHP_QUERY_RFC3986);
    }

    /** @return array{identity:string,email:string} */
    public function identity(array $flow, #[\SensitiveParameter] string $code): array
    {
        $provider = $flow['provider'];
        $client = config("services.$provider");
        $token = Http::asForm()->timeout(10)->withoutRedirecting()->post($client['token'], [
            'client_id' => $client['client_id'],
            'client_secret' => $client['client_secret'],
            'redirect_uri' => route('social.callback', $provider),
            'grant_type' => 'authorization_code',
            'code' => $code,
            ...($provider === 'google' ? ['code_verifier' => $flow['verifier']] : []),
        ])->throw()->json('id_token');

        if (! is_string($token)) {
            throw new UnexpectedValueException('Missing ID token');
        }

        $keys = Http::timeout(8)->withoutRedirecting()->get($client['keys'])->throw()->json('keys');
        $signingKeys = array_filter(is_array($keys) ? $keys : [], fn ($key) => ($key['alg'] ?? null) === 'RS256' && ($key['kty'] ?? null) === 'RSA' && ($key['use'] ?? null) === 'sig'
        );
        $claims = JWT::decode($token, JWK::parseKeySet(['keys' => $signingKeys]));
        if (! in_array($claims->iss ?? null, $client['issuers'], true)
            || ($claims->aud ?? null) !== $client['client_id']
            || ($claims->azp ?? $client['client_id']) !== $client['client_id']
            || ($claims->nonce ?? null) !== $flow['nonce']
            || ! is_int($claims->exp ?? null) || ! is_int($claims->iat ?? null)
            || ! is_string($claims->sub ?? null) || $claims->sub === ''
            || ! in_array($claims->email_verified ?? null, [true, 'true'], true)
            || ! is_string($claims->email ?? null) || ! filter_var($claims->email, FILTER_VALIDATE_EMAIL)
            || strlen($claims->email) > 254) {
            throw new UnexpectedValueException('Invalid identity claims');
        }

        return [
            'identity' => hash('sha256', $provider.':'.$claims->sub),
            'email' => strtolower($claims->email),
        ];
    }
}
