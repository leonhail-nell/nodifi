<?php

declare(strict_types=1);

namespace App\Observers;

use App\Jobs\RevokePassportTokens;
use App\Nodifi\Enum\RoleName;
use App\Role;
use App\User;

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
    }
}
