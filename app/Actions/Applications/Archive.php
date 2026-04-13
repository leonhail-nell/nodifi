<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Actions\Action;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Date;

final class Archive extends Action
{
    public function __invoke(Application $application): void
    {
        throw_if(
            filled(Application::scenarios()->find($application->id)),
            ApplicationException::cannotArchiveScenario($application)
        );

        throw_if(
            filled($application->archived_at),
            ApplicationException::alreadyArchived($application)
        );

        $application->update([
            'archived_at' => Date::now(),
        ]);
    }
}
