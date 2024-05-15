<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions;

use App\Exceptions\UserException;
use App\Models\Application\ReferralHub;
use App\User;
use Illuminate\Support\Facades\Gate;
use RuntimeException;

class ToggleOwnedReferralHubAvailability
{
    public function __invoke(User $user): ReferralHub
    {
        Gate::forUser($user)
            ->authorize('toggle-availability', ReferralHub::class);

        throw_if(
            is_null($user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        throw_if(
            is_null($user->defaultGroup->referralHub),
            RuntimeException::class
        );

        return $user->defaultGroup->referralHub->toggleAvailability();
    }
}
