<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Features\Quote;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Laravel\Pennant\Feature;

class QuoteController
{
    public function index(Request $request
    ) {
        abort_unless(Feature::active(Quote::class), 403);

        return Inertia::render('QuotesPage', [
            'nodifiCloudAccessToken' => $request->user()->createToken('embed')->accessToken,
        ]);
    }
}
