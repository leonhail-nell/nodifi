<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Data\Applications\ApplicationData;
use App\Data\Applications\LoanData;
use App\Models\Application\Application;

class GetApplicationController
{
    public function __invoke(Application $application)
    {
        return collect(ApplicationData::from($application)->toArray())
            ->put('loan', LoanData::tryFrom($application->loan));
    }
}
