<?php

declare(strict_types=1);

namespace App\Observers;

use App\Jobs\RevokePassportTokens;
use App\Jobs\Salesforce\SendSubscriptionToLevin;
use App\Nodifi\Enum\RoleName;
use App\Role;
use App\User;
use Log;
use Nova;

class UserObserver
{
    public function created(User $user): void
    {
        if (! $user->hasRole(RoleName::Registered)) {
            $user->roles()->attach(Role::where('name', RoleName::Registered->value)->first());
        }
    }

    public function updated(User $user): void
    {
        RevokePassportTokens::dispatchIf(
            $user->isDirty('active') && $user->active === 0,
            $user
        );

        /**
         * Nodifi direct partners should have a fake Subscription payload sent to Levin
         * so that we can keep data in sync between the systems.
         */
        Nova::whenServing(function () use ($user) {
            if (! config('features.provision_users_via_nodifi.enabled')) {
                return;
            }

            if (is_null($user->defaultGroup)) {
                Log::warning(sprintf('Unable to send fake subscription payload to Levin because User %s does not have a default group', $user->id));

                return;
            }

            if (is_null($user->userSetting)) {
                Log::warning(sprintf('Unable to send fake subscription payload to Levin because User %s does not have any user settings', $user->id));

                return;
            }

            if (is_null($user->defaultGroup->crm)) {
                SendSubscriptionToLevin::dispatchForUser($user);
            }
        });
    }
}
