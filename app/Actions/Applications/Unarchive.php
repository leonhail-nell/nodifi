<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use App\Nodifi\Concerns\Makeable;

class Unarchive
{
    use Makeable;

    public function __invoke(Application $application): void
    {
        throw_if(
            filled(Application::scenarios()->find($application->id)),
            ApplicationException::cannotUnarchiveScenario($application)
        );

        throw_if(
            empty($application->archived_at),
            ApplicationException::notArchived($application)
        );

        $application->update([
            'archived_at' => null,
        ]);
    }
}
