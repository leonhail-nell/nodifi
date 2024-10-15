<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHubAgreement;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\ReferralHubs\Actions\Agreement\CreatePendingReferralHubAgreement;
use App\ReferralHubs\Actions\Agreement\SendUpdatedReferralHubAgreement;
use App\ReferralHubs\Actions\TerminateOwnedReferralHubAgreement;
use App\ReferralHubs\Data\ReferralFees\ReferralFeeData;
use App\ReferralHubs\Data\ReferralHubAgreementMetaData;
use App\ReferralHubs\Http\Requests\UpdateReferralHubAgreementRequest;
use Illuminate\Http\Response as HttpResponse;

class UpdateOwnedReferralHubAgreementController extends Controller
{
    #[Operation('Update Referral Hub Agreement Fees')]
    #[Tag(ApiGroup::ReferralHubs->value)]
    #[Request(UpdateReferralHubAgreementRequest::class)]
    #[Response(ReferralHubAgreementMetaData::class, status: HttpResponse::HTTP_CREATED)]
    public function __invoke(
        UpdateReferralHubAgreementRequest $request,
        ReferralHubAgreement $referralHubAgreement,
        CreatePendingReferralHubAgreement $createReferralHubAgreement,
        SendUpdatedReferralHubAgreement $sendUpdatedReferralHubAgreement,
        TerminateOwnedReferralHubAgreement $terminateOwnedReferralHubAgreement,
    ): ReferralHubAgreementMetaData {
        $hubOwner = $request->user();

        /** @var \App\Models\Application\Group $existingGroup */
        $existingGroup = $referralHubAgreement->group;
        $referralHub = $referralHubAgreement->referralHub;

        $terminateOwnedReferralHubAgreement($hubOwner, $referralHubAgreement, sendTerminateMailable: false);

        $newReferralHubAgreement = $createReferralHubAgreement(
            user: $hubOwner,
            group: $existingGroup,
            referralHub: $referralHub,
            referralFees: ReferralFeeData::collection(ReferralFeeData::fromUpdateReferralHubAgreementRequest($request))
        );

        $sendUpdatedReferralHubAgreement($referralHubAgreement->group, $referralHub);

        return ReferralHubAgreementMetaData::fromReferralHubAgreement(
            user: $hubOwner,
            referralHub: $referralHub,
            agreement: $newReferralHubAgreement
        );
    }
}
