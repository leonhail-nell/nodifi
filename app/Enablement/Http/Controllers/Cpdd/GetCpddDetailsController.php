<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\Cpdd;

use App\Enablement\Data\Responses\CpddDetailsData;
use App\Models\Application\Application;
use Gate;

class GetCpddDetailsController
{
    public function __invoke(Application $application)
    {
        Gate::allowIf(
            condition: $application->requiresCpdd(),
            message: 'Application does not require a credit proposal disclosure document.'
        );

        if (! $application->creditProposalDisclosure) {
            $application->creditProposalDisclosure()->create();
        }

        return CpddDetailsData::fromApplication($application);
    }
}
