<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use Illuminate\Http\Request;
use Inertia\Inertia;

class CreateCreditPaperController
{
    public function __invoke(Request $request)
    {
        return Inertia::render('CreateCreditPaperPage', [
            'nodifiCloudAccessToken' => $request->user()->createToken('react-wrapper')->accessToken,
        ]);
    }
}
