<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Data\Responses\PersonOccupancyHistoryData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;

class GetAddressesForPersonController extends Controller
{
    public function __invoke(Application $application, Person $person)
    {
        return PersonOccupancyHistoryData::fromPerson($person);
    }
}
