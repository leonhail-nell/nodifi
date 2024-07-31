<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Actions\Referral\CreateReferral;
use App\Data\Referral\ReferralData;
use App\Http\Requests\Pages\CreateTickFlickRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

class TickFlickController
{
    public function index()
    {
        return Inertia::render('TickFlickPage', [
            'success' => Session::get('success') ?? false,
        ]);
    }

    public function store(CreateTickFlickRequest $request, CreateReferral $createTickFlick): RedirectResponse
    {
        $createTickFlick(
            ReferralData::fromCreateTickFlickRequest($request)
        );

        return to_route('inertia.tickflick.index')->with('success', true);
    }
}
