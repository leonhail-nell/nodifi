<?php

declare(strict_types=1);

namespace App\Features;

use App\User;

class NewSubmitViaApi
{
    public function before(User $user): ?bool
    {
        return config('features.new_submit_via_api.enabled');
    }

    public function resolve(User $user): bool
    {
        return config('features.new_submit_via_api.enabled') ?: false;
    }
}
