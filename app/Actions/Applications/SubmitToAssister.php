<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Services\AssisterSubmitService;

class SubmitToAssister
{
    use Makeable;

    public function __invoke(Application $application): Application
    {
        AssisterSubmitService::$routeName = 'assister-submit';

        throw_unless(
            $application->flowStatuses->first()?->flow?->slug,
            ApplicationException::cannotFindFlowStatus($application)
        );

        (new AssisterSubmitService([
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()?->flow?->slug,
            ],
        ], false))->run();

        return $application;
    }
}
