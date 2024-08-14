<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\ReferralHubs\Actions\UpdateReferralHub;
use App\ReferralHubs\Data\ReferralHubData;
use App\ReferralHubs\Http\Requests\UpdateReferralHubsRequest;
use Illuminate\Auth\Access\AuthorizationException;

class UpdateOwnedReferralHubController extends Controller
{
    #[Operation('Update Referral Hub')]
    #[Tag(ApiGroup::ReferralHubs->value)]
    #[Request(UpdateReferralHubsRequest::class)]
    #[Response(ReferralHubData::class)]
    public function __invoke(
        UpdateReferralHubsRequest $request,
        UpdateReferralHub $updateReferralHub,
    ) {
        $user = $request->user();
        $referralHub = $user->defaultGroup?->referralHub;

        throw_unless(
            filled($referralHub),
            new AuthorizationException('User does not belong to a referral hub')
        );

        return ReferralHubData::fromReferralHub(
            $updateReferralHub(
                user: $user,
                referralHub: $referralHub,
                description: $request->input('description'),
                phone: $request->input('phone'),
                email: $request->input('email'),
                available: $referralHub->available,
            )
        );
    }
}
