<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class DownloadController extends Controller
{
    public function file(string $platform): Response
    {
        return response(config('downloads.'.$platform.'.name'), 200, [
            'X-Robots-Tag' => 'noindex',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Aurora-VPN-'.$platform.'.txt"',
        ]);
    }
}
