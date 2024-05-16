<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Data\ContactData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ContactPageController
{
    public function __invoke(Request $request)
    {
        return Inertia::render('ContactPage', [
            'teams' => collect(Storage::disk('shared')->json('contacts.json'))
                ->groupBy('team')->map(
                    fn ($c) => ContactData::collection($c)
                ),
            'referralHubPhoneNumber' => match (tenant()->name) {
                'Loan Market' => '1300 443 410',
                default => '1300 769 416'
            },
            'nodifiCloudAccessToken' => $request->user()->createToken('embed')->accessToken,
        ]);
    }
}
