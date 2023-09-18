<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Applications;

use App\Actions\Applications\Unarchive;
use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;

class UnarchiveApplicationController extends Controller
{
    public function __invoke(
        Application $application,
        Unarchive $unarchive,
    ) {
        $this->authorize('update', $application);

        $unarchive($application);

        return back()->withNotification(
            NotificationType::Success,
            sprintf('Application "%s" Unarchived.', $application->applicationName()),
            'It is now visible in MyApps.'
        );
    }
}
