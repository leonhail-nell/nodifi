<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions;

use App\Exceptions\UserException;
use App\User;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class GetReferralHubGroups
{
    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Models\Application\Group>
     */
    public function __invoke(
        User $user,
    ): Collection {
        throw_if(
            is_null($user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        abort_unless(
            filled($user->defaultGroup->referralHub),
            Response::HTTP_NOT_FOUND
        );

        $referralAgreementsGroups = $user
            ->defaultGroup
            ->referralHub
            ->agreements()
            ->active()
            ->with('group')
            ->get()
            ->map->group;

        return $referralAgreementsGroups;
    }
}
