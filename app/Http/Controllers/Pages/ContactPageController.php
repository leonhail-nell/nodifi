<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Data\ContactData;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ContactPageController
{
    public function __invoke()
    {
        return Inertia::render('ContactPage', [
            'teams' => collect(Storage::disk('shared')->json('contacts.json'))
                ->filter(fn ($c) => collect($c['tenants'])->contains(tenant()->name))
                ->groupBy('team')->map(
                    fn ($c) => ContactData::collection($c)
                ),
            'referralHubPhoneNumber' => match (tenant()->name) {
                'Loan Market' => '1300 443 410',
                default => '1300 769 416'
            },
        ]);
    }
}
