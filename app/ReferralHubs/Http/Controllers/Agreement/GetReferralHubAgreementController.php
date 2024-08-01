<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers\Agreement;

use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHub;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\ReferralHubs\Actions\Agreement\GetReferralHubAgreement;
use App\ReferralHubs\Data\ReferralHubAgreementMetaData;
use Illuminate\Http\Request;

class GetReferralHubAgreementController extends Controller
{
    #[Operation('Get Referral Hub Agreement')]
    #[Tag(ApiGroup::ReferralHubAgreements->value)]
    #[Response(ReferralHubAgreementMetaData::class)]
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
