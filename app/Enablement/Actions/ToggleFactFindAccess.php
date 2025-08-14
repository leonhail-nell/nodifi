<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Models\Application\Application;
use App\User;
use Illuminate\Support\Facades\Gate;

final readonly class ToggleFactFindAccess
{
    public function __invoke(Application $application, User $user): Application
    {
        Gate::denyIf(
            $user->isB2c() || $user->isCustomerPortalUser()
        );

        Gate::forUser($user)
            ->authorize('update', $application);

        return $application->toggleFactFindAccess();
    }
}
