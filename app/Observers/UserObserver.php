<?php

declare(strict_types=1);

namespace App\Observers;

use App\Jobs\RevokePassportTokens;
use App\Nodifi\Enum\RoleName;
use App\NodifiCRM\Jobs\DeactivateUser;
use App\Notifications\UserDeactivated;
use App\Role;
use App\User;
use Illuminate\Support\Facades\Notification;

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

        if ($this->isNodifiCrmDeactivation($user)) {
            Notification::route('slack', config('services.slack.notifications.deactivation_channel'))->notify(
                new UserDeactivated($user)
            );

            DeactivateUser::dispatch($user);
        }
    }

    private function isNodifiCrmDeactivation(User $user): bool
    {
        return $user->isDirty('active') && $user->active === 0 && $user->defaultGroup?->usesNodifiCrm();
    }
}
