<?php

declare(strict_types=1);

namespace App\Crm\Actions;

use App\Crm\Notifications\ApplicationAssigned;
use App\Models\Application\Application;
use App\User;

final readonly class SendApplicationAssignedNotification
{
    public function __invoke(
        Application $application,
        ?User $assignedBy = null,
    ): void {
        $assignee = $application->owner;

        if (is_null($assignee) || is_null($assignee->defaultGroup)) {
            return;
        }

        if (! $assignee->defaultGroup->can_access_new_crm) {
            return;
        }

        // If the broker has assigned it to themselves, no notification needs to be sent
        if ($assignee->id === $assignedBy?->id) {
            return;
        }

        $assignee->notify(new ApplicationAssigned($assignee, $application));
    }
}
