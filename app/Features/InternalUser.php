<?php

declare(strict_types=1);

namespace App\Features;

use App\User;

class InternalUser
{
    public function resolve(User $user): mixed
    {
        return $user->isInternal();
    }
}
