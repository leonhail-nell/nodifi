<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Actions\ValidatePrivacyAndCreditGuide;
use App\Models\Application\Application;
use App\Models\Application\Person;

final readonly class ValidatePrivacyAndCreditGuideController
{
    public function __invoke(
        Application $application,
        Person $person,
        ValidatePrivacyAndCreditGuide $validatePrivacyAndCreditGuide,
    ) {
        $validatePrivacyAndCreditGuide($application, $person);
    }
}
