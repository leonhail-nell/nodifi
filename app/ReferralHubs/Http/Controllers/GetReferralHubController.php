<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHub;
use App\ReferralHubs\Data\ReferralHubData;

class GetReferralHubController extends Controller
{
    public function __invoke(
        ReferralHub $referralHub,
    ): ReferralHubData {
        return ReferralHubData::from($referralHub);
    }
}
