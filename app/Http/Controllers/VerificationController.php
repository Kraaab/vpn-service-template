<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function notice(Request $request): RedirectResponse
    {
        return $request->user()->hasVerifiedEmail()
            ? to_route('account')
            : to_route('home', ['auth' => 'verify']);
    }

    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        return redirect()->intended(route('account'));
    }

    public function resend(Request $request): JsonResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return response()->json(['redirect' => route('account')]);
        }

        $request->user()->sendEmailVerificationNotification();

        return response()->json(['mode' => 'resent']);
    }
}
