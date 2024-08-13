<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Controllers;

use App\Data\Groups\GroupListData;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\PartnerPortal\Referrals\Actions\GetReferralHubGroups;
use Illuminate\Http\Request;
use Spatie\LaravelData\DataCollection;

class GetReferralHubGroupsController extends Controller
{
    #[Operation('Get Referral Hub Groups')]
    #[Tag(ApiGroup::ReferralHubs->value)]
    #[Response(GroupListData::class, isCollection: true)]
    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Data\Groups\GroupListData>
     */
    public function __invoke(
        Request $request,
        GetReferralHubGroups $getReferralHubGroups,
    ): DataCollection {
        return GroupListData::collection(
            $getReferralHubGroups(
                user: $request->user()
            )
        );
    }
}
