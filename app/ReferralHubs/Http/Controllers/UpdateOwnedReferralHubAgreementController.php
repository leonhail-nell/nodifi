<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Application\Group;
use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Actions\Agreement\CreatePendingReferralHubAgreement;
use App\ReferralHubs\Actions\Agreement\SendUpdatedReferralHubAgreement;
use App\ReferralHubs\Actions\TerminateOwnedReferralHubAgreement;
use App\ReferralHubs\Data\ReferralFees\ReferralFeeData;
use App\ReferralHubs\Data\ReferralHubAgreementMetaData;
use App\ReferralHubs\Http\Requests\UpdateReferralHubAgreementRequest;
use Spatie\LaravelData\DataCollection;

class UpdateOwnedReferralHubAgreementController extends Controller
{
    public function __invoke(
        UpdateReferralHubAgreementRequest $request,
        ReferralHubAgreement $referralHubAgreement,
        CreatePendingReferralHubAgreement $createReferralHubAgreement,
        SendUpdatedReferralHubAgreement $sendUpdatedReferralHubAgreement,
        TerminateOwnedReferralHubAgreement $terminateOwnedReferralHubAgreement,
    ): ReferralHubAgreementMetaData {
        $hubOwner = $request->user();

        /** @var Group $existingGroup */
        $existingGroup = $referralHubAgreement->group;
        $referralHub = $referralHubAgreement->referralHub;

        $terminateOwnedReferralHubAgreement($hubOwner, $referralHubAgreement, sendTerminateMailable: false);

        /** @var DataCollection<array-key, ReferralFeeData> $referralFees */
        $referralFees = ReferralFeeData::collect(ReferralFeeData::fromUpdateReferralHubAgreementRequest($request), DataCollection::class);

        $newReferralHubAgreement = $createReferralHubAgreement(
            user: $hubOwner,
            group: $existingGroup,
            referralHub: $referralHub,
            referralFees: $referralFees
        );

        $sendUpdatedReferralHubAgreement($referralHubAgreement->group, $referralHub);

        return ReferralHubAgreementMetaData::fromReferralHubAgreement(
            user: $hubOwner,
            referralHub: $referralHub,
            agreement: $newReferralHubAgreement
        );
    }
}
