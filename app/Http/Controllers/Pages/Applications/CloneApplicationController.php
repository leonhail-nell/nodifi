<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Applications;

use App\Actions\Applications\CloneApplication;
use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;

class CloneApplicationController extends Controller
{
    public function __invoke(
        Application $application,
        CloneApplication $cloneApplication,
    ) {
        $this->authorize('update', $application);

        $clone = $cloneApplication($application);

        return redirect()->route('inertia.applications.show', [
            'application' => $clone->guid,
        ])->withNotification(
            NotificationType::Success,
            sprintf('Application "%s" Cloned.', $application->applicationName()),
            'You have been redirected to the new application.'
        );
    }
}
