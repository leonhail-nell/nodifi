<?php

declare(strict_types=1);

namespace App\Features;

use App\User;

class Equifax
{
    public function before(User $user): bool
    {
        return $this->resolve($user);
    }

    public function resolve(User $user): bool
    {
        return $user->defaultGroup?->isEquifaxEnabled() === true;
    }
}
