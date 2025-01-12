<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\ReferralHubs\Actions\GetOwnedReferralHub;
use App\ReferralHubs\Data\ReferralHubData;
use Illuminate\Http\Request;

class GetOwnedReferralHubController extends Controller
{
    public function __invoke(
        Request $request,
        GetOwnedReferralHub $getOwnedReferralHub,
    ): ReferralHubData {
        return ReferralHubData::from(
            $getOwnedReferralHub($request->user()),
        );
    }
}
