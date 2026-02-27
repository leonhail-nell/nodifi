<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Application\Group;
use App\ReferralHubs\Data\Responses\ReferrerData;
use Illuminate\Http\Request;
use Spatie\LaravelData\DataCollection;

class GetPrivateIntroducersController extends Controller
{
    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\ReferralHubs\Data\Responses\ReferrerData>
     */
    public function __invoke(
        Request $request,
        Group $group,
    ): DataCollection {
        $brokerGroup = $request
            ->authenticatedUser()
            ->defaultGroupOrFail();

        $introducerGroup = $brokerGroup
            ->partners
            ->first->hasKey($group->id);

        return ReferrerData::collection(
            $introducerGroup
                ?->users
                ->sortBy->name
                ->values()
        );
    }
}
