<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Data\Applications\PurchaseData;
use App\Models\Application\Application;

class SecuritiesController
{
    public function __invoke(Application $application)
    {
        return collect(PurchaseData::from($application->purchases));
    }
}
