<?php

declare(strict_types=1);

namespace App\Features;

use App\User;

class InternalUser
{
    public function before(User $user): bool
    {
        return $this->resolve($user);
    }

    public function resolve(User $user): mixed
    {
        return $user->isInternal();
    }
}
