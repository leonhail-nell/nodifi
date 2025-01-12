<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Data\ReferralHubOwnedAgreementData;
use Illuminate\Http\Request;

class GetOwnedReferralHubAgreementController extends Controller
{
    public function __invoke(
        Request $request,
        ReferralHubAgreement $referralHubAgreement,
    ): ReferralHubOwnedAgreementData {
        return ReferralHubOwnedAgreementData::fromReferralHubAgreement(
            agreement: $referralHubAgreement
        );
    }
}
