<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use Illuminate\Http\Request;
use Inertia\Inertia;

class NodifiToolsController
{
    public function __invoke(Request $request)
    {
        abort_if(isAfx(), 404);

        return Inertia::render('NodifiToolsPage', [
            'nodifiCloudAccessToken' => $request->user()->createToken('embed')->accessToken,
        ]);
    }
}
