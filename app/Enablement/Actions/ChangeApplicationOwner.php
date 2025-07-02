<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Models\Application\Application;
use App\User;

final readonly class ChangeApplicationOwner
{
    public function __invoke(
        Application $application,
        User $owner,
    ): Application {
        $application->owner()
            ->associate($owner)
            ->save();

        return $application->refresh();
    }
}
