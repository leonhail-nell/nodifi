<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHub;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\ReferralHubs\Data\ReferralHubData;

class GetReferralHubController extends Controller
{
    #[Operation('Get Referral Hub')]
    #[Tag(ApiGroup::ReferralHubs->value)]
    #[Response(ReferralHubData::class)]
    public function __invoke(
        ReferralHub $referralHub,
    ): ReferralHubData {
        return ReferralHubData::from($referralHub);
    }
}
