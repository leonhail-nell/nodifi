<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\BusinessEntities;

use App\Enablement\Data\Responses\IndividualBusinessData;
use App\Models\Application\Application;
use App\Models\Application\Business;

class GetIndividualBusinessController
{
    public function __invoke(
        Application $application,
        Business $business,
    ): IndividualBusinessData {
        return IndividualBusinessData::fromBusiness($business);
    }
}
