<?php

declare(strict_types=1);

namespace App\Features;

use App\User;

class EquifaxForApplications
{
    public function before(User $user): ?bool
    {
        return config('features.equifax_application_forms.enabled');
    }

    public function resolve(User $user): bool
    {
        return config('features.equifax_application_forms.enabled') ?: false;
    }
}
