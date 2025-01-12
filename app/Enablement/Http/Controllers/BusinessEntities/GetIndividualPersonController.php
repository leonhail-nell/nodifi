<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\BusinessEntities;

use App\Enablement\Data\Responses\IndividualPersonData;
use App\Models\Application\Application;
use App\Models\Application\Person;

class GetIndividualPersonController
{
    public function __invoke(
        Application $application,
        Person $person,
    ): IndividualPersonData {
        return IndividualPersonData::fromPerson($person);
    }
}
