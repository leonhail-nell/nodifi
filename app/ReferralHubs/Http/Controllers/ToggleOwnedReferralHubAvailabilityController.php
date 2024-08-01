<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response as OpenApiResponse;
use App\OpenApi\Attributes\Tag;
use App\ReferralHubs\Actions\ToggleOwnedReferralHubAvailability;
use App\ReferralHubs\Data\ReferralHubData;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ToggleOwnedReferralHubAvailabilityController extends Controller
{
    #[Operation('Toggle Owned Referral Hub Availability')]
    #[Tag(ApiGroup::ReferralHubsOwned->value)]
    #[OpenApiResponse(ReferralHubData::class)]
    public function __invoke(
        Request $request,
        ToggleOwnedReferralHubAvailability $toggleOwnedReferralHubAvailability,
    ): Response {
        return response(
            ReferralHubData::from(
                $toggleOwnedReferralHubAvailability($request->user())
            )
        );
    }
}
