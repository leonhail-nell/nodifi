<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\ReferralHubs\Actions\ToggleOwnedReferralHubAvailability;
use App\ReferralHubs\Data\ReferralHubData;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ToggleOwnedReferralHubAvailabilityController extends Controller
{
    public function __invoke(
        Request $request,
        ToggleOwnedReferralHubAvailability $toggleOwnedReferralHubAvailability,
    ): Response {
        return response(
            ReferralHubData::from(
                $toggleOwnedReferralHubAvailability($request->user())
            )
        );
    }
}
