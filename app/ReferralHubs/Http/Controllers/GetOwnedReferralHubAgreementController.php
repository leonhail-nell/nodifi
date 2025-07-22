<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Data\ReferralHubOwnedAgreementData;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;

class GetOwnedReferralHubAgreementController extends Controller
{
    public function __invoke(
        Request $request,
        ReferralHubAgreement $referralHubAgreement,
    ): ReferralHubOwnedAgreementData {
        throw_if(
            is_null($hub = $request->authenticatedUser()->defaultGroup?->referralHub) || $hub->id !== $referralHubAgreement->referralHub->id,
            new AuthorizationException('You do not own this agreement.')
        );

        return ReferralHubOwnedAgreementData::fromReferralHubAgreement(
            agreement: $referralHubAgreement
        );
    }
}
