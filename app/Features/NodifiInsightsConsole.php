<?php

declare(strict_types=1);

namespace App\Features;

use App\User;

class NodifiInsightsConsole
{
    public function resolve(User $user): bool
    {
        return false;
    }
}
