<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers\Agreement;

use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHub;
use App\ReferralHubs\Actions\Agreement\GetReferralHubAgreement;
use App\ReferralHubs\Data\ReferralHubAgreementMetaData;
use Illuminate\Http\Request;

class GetReferralHubAgreementController extends Controller
{
    public function __invoke(
        Request $request,
        ReferralHub $referralHub,
        GetReferralHubAgreement $getReferralHubAgreement,
    ): ReferralHubAgreementMetaData {
        return ReferralHubAgreementMetaData::fromReferralHubAgreement(
            user: $request->user(),
            referralHub: $referralHub,
            agreement: $getReferralHubAgreement($request->user(), $referralHub),
        );
    }
}
