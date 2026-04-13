<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NodifiCxController extends Controller
{
    public function __invoke(Request $request)
    {
        $url = parse_url(config('widget.data_url'));

        return view('nodificx', [
            'secret' => $request->input('secret'),
            'name' => config('widget.name'),
            'src' => "{$url['scheme']}://{$url['host']}/widget/nodificx-widget.js",
        ]);
    }
}
