<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SearchController extends Controller
{
    public function robots(): Response
    {
        $body = "User-agent: *\nAllow: /\n\nSitemap: ".route('sitemap')."\n";

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $pages = [route('home').'/'];
        foreach (array_keys(config('documents')) as $slug) {
            $pages[] = route('documents.'.$slug);
        }
        foreach (array_keys(config('downloads')) as $platform) {
            $pages[] = route('download.show', $platform);
        }

        return response()->view('sitemap', ['pages' => $pages], 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
