<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Data\Responses\BusinessDetailsData;
use App\Models\Application\Application;
use App\Models\Application\Person;

final readonly class GetBusinessDetailsController
{
    public function __invoke(Application $application, Person $person)
    {
        return BusinessDetailsData::fromPerson(
            $person
        );
    }
}
