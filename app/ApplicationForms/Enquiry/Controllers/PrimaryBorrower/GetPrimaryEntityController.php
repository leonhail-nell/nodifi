<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Models\Application\Application;
use App\Models\Application\Business;

final readonly class GetPrimaryEntityController
{
    public function __invoke(
        Application $application,
        Business $business,
    ) {
        return BusinessData::fromBusiness($business);
    }
}
