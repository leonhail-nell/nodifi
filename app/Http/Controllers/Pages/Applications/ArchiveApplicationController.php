<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Applications;

use App\Actions\Applications\Archive;
use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;

class ArchiveApplicationController extends Controller
{
    public function __invoke(
        Application $application,
        Archive $archive,
    ) {
        $this->authorize('update', $application);

        $archive($application);

        return back()->withNotification(
            NotificationType::Success,
            sprintf('Application "%s" Archived.', $application->applicationName()),
            'It is now visible in Archived MyApps.'
        );
    }
}
