<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHub;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\ReferralHubs\Actions\UpdateReferralHub;
use App\ReferralHubs\Data\ReferralHubData;
use App\ReferralHubs\Http\Requests\UpdateReferralHubsRequest;

class UpdateReferralHubController extends Controller
{
    #[Operation('Update Referral Hubs')]
    #[Tag(ApiGroup::ReferralHubs->value)]
    #[Request(UpdateReferralHubsRequest::class)]
    #[Response(ReferralHubData::class)]
    public function __invoke(
        UpdateReferralHubsRequest $request,
        ReferralHub $referralHub,
        UpdateReferralHub $updateReferralHub,
    ) {
        return ReferralHubData::fromReferralHub(
            $updateReferralHub(
                referralHub: $referralHub,
                user: $request->user(),
                description: $request->input('description'),
                phone: $request->input('phone'),
                email: $request->input('email'),
                available: $referralHub->available,
            )
        );
    }
}
