<?php

declare(strict_types=1);

namespace App\Features;

use App\User;

class ApplicationForms
{
    public function before(User $user): bool
    {
        return $this->resolve($user);
    }

    public function resolve(User $user): bool
    {
        return $user->userSetting->can_use_application_forms;
    }
}
