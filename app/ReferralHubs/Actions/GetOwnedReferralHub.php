<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions;

use App\Exceptions\UserException;
use App\Models\Application\ReferralHub;
use App\User;
use Illuminate\Support\Facades\Gate;

class GetOwnedReferralHub
{
    public function __invoke(User $user): ReferralHub
    {
        Gate::forUser($user)
            ->authorize('view-owned', ReferralHub::class);

        throw_if(
            is_null($user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        return ReferralHub::where('group_id', $user->defaultGroup->id)->firstOrFail();
    }
}
