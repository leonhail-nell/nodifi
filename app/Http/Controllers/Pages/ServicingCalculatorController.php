<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use Illuminate\Http\Request;
use Inertia\Inertia;

class ServicingCalculatorController
{
    public function __invoke(Request $request)
    {
        return Inertia::render('ServicingCalculatorPage', [
            'nodifiCloudAccessToken' => $request->user()->createToken('embed')->accessToken,
        ]);
    }
}
