<?php

declare(strict_types=1);

namespace App\Features;

use App\User;

class Integration
{
    public function resolve(User $user): bool
    {
        return boolval($user->userSetting->can_select_integrations);
    }
}
