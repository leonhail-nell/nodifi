<?php

declare(strict_types=1);

namespace App\Observers;

use App\Jobs\RevokePassportTokens;
use App\Nodifi\Enum\RoleName;
use App\NodifiCRM\Jobs\SyncUserStatusToNodifiCRM;
use App\Notifications\UserStatusNotification;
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

        if ($this->shouldSyncUserStatusToNodifiCrm($user)) {
            Notification::route('slack', config('services.slack.notifications.deactivation_channel'))->notify(
                new UserStatusNotification($user)
            );

            SyncUserStatusToNodifiCRM::dispatch($user);
        }
    }

    private function shouldSyncUserStatusToNodifiCrm(User $user): bool
    {
        return $user->isDirty('active') && $user->defaultGroup?->usesNodifiCrm();
    }
}
