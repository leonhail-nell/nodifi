<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Data\Groups\GroupListData;
use App\Http\Controllers\Controller;
use App\ReferralHubs\Actions\GetReferralHubGroups;
use Illuminate\Http\Request;
use Spatie\LaravelData\DataCollection;

class GetOwnedReferralHubGroupsController extends Controller
{
    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Data\Groups\GroupListData>
     */
    public function __invoke(
        Request $request,
        GetReferralHubGroups $getReferralHubGroups,
    ): DataCollection {
        return GroupListData::collect(
            $getReferralHubGroups(
                user: $request->user()
            ),
            DataCollection::class
        );
    }
}
