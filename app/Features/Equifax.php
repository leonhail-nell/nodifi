<?php

declare(strict_types=1);

namespace App\Features;

use App\User;

class Equifax
{
    public function resolve(User $user): bool
    {
        return $user->groups->filter->isEquifaxEnabled()->isNotEmpty();
    }
}
