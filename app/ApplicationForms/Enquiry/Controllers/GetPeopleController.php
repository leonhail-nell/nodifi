<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Data\Responses\PersonData;
use App\Models\Application\Application;

class GetPeopleController
{
    public function __invoke(
        Application $application,
    ) {
        return PersonData::collection(
            $application
                ->people
                ->reject->isKeyContact()
                ->values()
        );
    }
}
