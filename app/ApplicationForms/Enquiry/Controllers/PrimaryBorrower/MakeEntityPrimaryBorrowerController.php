<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Enquiry\Actions\ChangePrimaryBorrower;
use App\ApplicationForms\Enquiry\Data\Responses\PrimaryBorrowerData;
use App\Models\Application\Application;
use App\Models\Application\Business;

final readonly class MakeEntityPrimaryBorrowerController
{
    public function __invoke(
        Application $application, 
        Business $business,
        ChangePrimaryBorrower $changePrimaryBorrower
    ) {
        return PrimaryBorrowerData::tryFrom(
            $changePrimaryBorrower->__invoke($application, $business)
        );
    }
}
