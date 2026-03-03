<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Application\Group;
use App\ReferralHubs\Data\Responses\ReferrerData;
use App\User;
use Illuminate\Http\Request;

class GetPrivateIntroducersController extends Controller
{
    public function __invoke(
        Request $request,
        Group $group,
    ) {
        $brokerGroup = $request
            ->authenticatedUser()
            ->defaultGroupOrFail()
            ->load([
                'users.individuals',
                'users.userSetting',
            ]);

        $introducerGroup = $brokerGroup
            ->partners
            ->first->hasKey($group->id);

        return $introducerGroup
            ?->users
            ->filter->isActiveIntroducer()
            ->map(fn (User $user) => ReferrerData::fromUserAndIndividual(
                user: $user,
                individual: $user->introducerIndividualForBrokerGroup($brokerGroup),
            ))
            ->sortBy->name
            ->values() ?: [];
    }
}
