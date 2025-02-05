<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Models\Application\Application;
use App\User;
use Illuminate\Support\Facades\Gate;

class ToggleApplicationLocked
{
    public function __invoke(Application $application, ?User $user): Application
    {
        Gate::denyIf(
            is_null($user) || $application->isReferredBy($user),
        );

        return $application->toggleLocked();
    }
}
