<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHubAgreement;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\ReferralHubs\Data\ReferralHubOwnedAgreementData;
use Illuminate\Http\Request;

class GetOwnedReferralHubAgreementController extends Controller
{
    #[Operation('Get Owned Referral Hub Agreement')]
    #[Tag(ApiGroup::ReferralHubsOwned->value)]
    #[Response(ReferralHubOwnedAgreementData::class)]
    public function __invoke(
        Request $request,
        ReferralHubAgreement $referralHubAgreement,
    ): ReferralHubOwnedAgreementData {
        return ReferralHubOwnedAgreementData::fromReferralHubAgreement(
            agreement: $referralHubAgreement
        );
    }
}
