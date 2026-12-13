<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = ['ru', 'en'];
        $locale = $request->cookie('locale');
        $choice = $request->query('lang');

        $switching = $request->isMethod('GET') && in_array($choice, $supported, true);
        if ($switching) {
            $locale = $choice;
        }

        app()->setLocale(in_array($locale, $supported, true) ? $locale : config('app.locale'));

        $response = $next($request);
        if ($switching) {
            $response->headers->setCookie(cookie('locale', $choice, 60 * 24 * 365));
        }

        return $response;
    }
}
