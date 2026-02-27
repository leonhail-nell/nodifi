<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions;

use App\Data\Groups\GroupListData;
use App\Exceptions\UserException;
use App\Models\Application\Group;
use App\User;
use Illuminate\Support\Collection;

class GetPrivateIntroducerGroups
{
    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Data\Groups\GroupListData>
     */
    public function __invoke(User $user): Collection
    {
        throw_if(
            is_null($user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        return Group::where('destination_group_id', $user->defaultGroup->id)
            ->active()
            ->get()
            ->sortBy->name
            ->values()
            ->map(fn (Group $group) => GroupListData::fromGroup($group));
    }
}
