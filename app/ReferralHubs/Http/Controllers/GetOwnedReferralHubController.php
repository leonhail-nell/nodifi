<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\ReferralHubs\Actions\GetOwnedReferralHub;
use App\ReferralHubs\Data\ReferralHubData;
use Illuminate\Http\Request;

class GetOwnedReferralHubController extends Controller
{
    #[Operation('Get Owned Referral Hub')]
    #[Tag(ApiGroup::ReferralHubsOwned->value)]
    #[Response(ReferralHubData::class)]
    public function __invoke(
        Request $request,
        GetOwnedReferralHub $getOwnedReferralHub,
    ): ReferralHubData {
        return ReferralHubData::from(
            $getOwnedReferralHub($request->user()),
        );
    }
}
