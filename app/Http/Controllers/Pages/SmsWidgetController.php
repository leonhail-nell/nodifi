<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use Illuminate\Http\Request;
use Inertia\Inertia;

class SmsWidgetController
{
    public function __invoke(
        Request $request,
    ) {
        return Inertia::render('SmsWidgetPage', [
            'nodifiCloudAccessToken' => $request->user()->createToken('react-wrapper')->accessToken,
        ]);
    }
}
