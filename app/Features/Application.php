<?php

declare(strict_types=1);

namespace App\Features;

use App\User;

class Application
{
    public function before(User $user): bool
    {
        return $this->resolve($user);
    }

    public function resolve(User $user): bool
    {
        return (bool) ($user->userSetting->can_select_application);
    }
}
