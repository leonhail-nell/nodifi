<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Application\Group;
use App\ReferralHubs\Actions\GetReferralHubGroups;
use App\ReferralHubs\Data\Responses\ReferrerData;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Spatie\LaravelData\DataCollection;

class GetOwnedGroupReferrersController extends Controller
{
    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\ReferralHubs\Data\Responses\ReferrerData>
     */
    public function __invoke(
        Request $request,
        Group $group,
        GetReferralHubGroups $getReferralHubGroups,
    ): DataCollection {
        $groups = $getReferralHubGroups(
            user: $request->user()
        );

        abort_unless(
            $groups->pluck('id')->contains($group->id),
            Response::HTTP_FORBIDDEN
        );

        return ReferrerData::collect(
            $group
                ->users
                ->sortBy->name
                ->values(),
            DataCollection::class
        );
    }
}
