<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NodifiCxController extends Controller
{
    public function __invoke(Request $request)
    {
        return view('nodificx', [
            'secret' => $request->get('secret'),
            'name' => config('widget.name'),
            'src' => config('widget.data_url').'widget/nodificx.js',
        ]);
    }
}
