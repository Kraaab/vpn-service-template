<?php

namespace App\Http\Controllers;

use App\Http\Requests\CredentialsRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordController extends Controller
{
    public function send(CredentialsRequest $request): JsonResponse
    {
        Password::sendResetLink($request->safe()->only(['email']));

        return response()->json(['mode' => 'sent']);
    }

    public function open(Request $request, string $token): RedirectResponse
    {
        $email = $request->query('email');
        $user = is_string($email) ? User::whereEmail($email)->first() : null;

        if (! $user || ! Password::tokenExists($user, $token)) {
            return to_route('home', ['auth' => 'invalid']);
        }

        $request->session()->put('reset', ['email' => $email, 'token' => $token, 'id' => Str::random(32)]);

        return to_route('home', ['auth' => 'reset']);
    }

    public function update(CredentialsRequest $request): JsonResponse
    {
        $reset = $request->session()->get('reset');
        if (! $reset || $request->input('reset_id') !== $reset['id']) {
            return response()->json(['mode' => 'invalid']);
        }

        $request->session()->forget('reset');
        unset($reset['id']);

        $status = Password::reset(
            [...$reset, 'password' => $request->validated('password')],
            function (User $user, string $password): void {
                $user->password = $password;
                $user->setRememberToken(Str::random(60));
                $user->save();
                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PasswordReset) {
            return response()->json(['mode' => 'invalid']);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['redirect' => route('home', ['auth' => 'done'])]);
    }
}
