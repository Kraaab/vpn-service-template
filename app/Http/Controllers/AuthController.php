<?php

namespace App\Http\Controllers;

use App\Http\Requests\CredentialsRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(CredentialsRequest $request): JsonResponse
    {
        $user = User::create([
            'name' => Str::before($request->validated('email'), '@'),
            ...$request->safe()->only(['email', 'password']),
        ]);

        Auth::login($user);
        event(new Registered($user));

        return $this->signedIn($request);
    }

    public function login(CredentialsRequest $request): JsonResponse
    {
        if (! Auth::attempt($request->safe()->only(['email', 'password']))) {
            throw ValidationException::withMessages(['password' => __('Неверная почта или пароль.')]);
        }

        return $this->signedIn($request);
    }

    private function signedIn(Request $request): JsonResponse
    {
        $request->session()->regenerate();
        $request->session()->put('password_hash_web', Auth::guard()->hashPasswordForCookie($request->user()->getAuthPassword()));

        return response()->json(['redirect' => redirect()->intended(route('account'))->getTargetUrl()]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }
}
