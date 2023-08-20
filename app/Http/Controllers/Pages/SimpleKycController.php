<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use Illuminate\Http\Request;
use Inertia\Inertia;

class SimpleKycController
{
    public function __invoke(Request $request)
    {
        return Inertia::render('SimpleKycPage', [
            'nodifiCloudAccessToken' => $request->user()->createToken('embed')->accessToken,
        ]);
    }
}
