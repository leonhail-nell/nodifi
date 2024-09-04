<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use Illuminate\Http\Request;
use Inertia\Inertia;

class NewReferralController
{
    public function __invoke(Request $request)
    {
        if (is_null($request->user()->defaultGroup->referralHub)) {
            return to_route('inertia.tickflick.index');
        }

        return Inertia::render('NewReferralPage', [
            'nodifiCloudAccessToken' => $request->user()->createToken('embed')->accessToken,
        ]);
    }
}
