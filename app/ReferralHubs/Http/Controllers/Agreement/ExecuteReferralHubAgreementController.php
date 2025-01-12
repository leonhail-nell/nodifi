<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers\Agreement;

use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHub;
use App\ReferralHubs\Actions\Agreement\ExecuteReferralHubAgreement;
use App\ReferralHubs\Data\ReferralHubAgreementMetaData;
use Illuminate\Http\Request;

class ExecuteReferralHubAgreementController extends Controller
{
    public function __invoke(
        Request $request,
        ReferralHub $referralHub,
        ExecuteReferralHubAgreement $executeReferralHubAgreement,
    ): ReferralHubAgreementMetaData {
        return ReferralHubAgreementMetaData::fromReferralHubAgreement(
            user: $request->user(),
            referralHub: $referralHub,
            agreement: $executeReferralHubAgreement($request->user(), $referralHub),
        );
    }
}
