<?php

declare(strict_types=1);

namespace App\Observers;

use App\Jobs\RevokePassportTokens;
use App\User;

class UserObserver
{
    public function updated(User $user)
    {
        RevokePassportTokens::dispatchIf(
            $user->isDirty('active') && $user->active === 0,
            $user
        );

    }
}
