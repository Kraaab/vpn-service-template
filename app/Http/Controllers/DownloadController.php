<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\View\View;

class DownloadController extends Controller
{
    public function show(string $platform): View
    {
        return view('downloads', ['platform' => $platform, 'name' => config('downloads.'.$platform)]);
    }

    public function file(string $platform): Response
    {
        return response(config('downloads.'.$platform), 200, [
            'X-Robots-Tag' => 'noindex',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Aurora-VPN-'.$platform.'.txt"',
        ]);
    }
}
