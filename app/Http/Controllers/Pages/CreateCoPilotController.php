<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use Illuminate\Http\Request;
use Inertia\Inertia;

final readonly class CreateCoPilotController
{
    public function __invoke(Request $request)
    {
        return Inertia::render('Afx/CreateCoPilotPage', [
            'nodifiCloudAccessToken' => $request->user()?->createToken('embed')?->accessToken,
        ]);
    }
}
