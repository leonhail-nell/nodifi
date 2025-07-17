<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Data\Responses\PersonData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;

final class GetPersonController extends Controller
{
    public function __invoke(
        Application $application,
        Person $person,
    ) {
        return PersonData::fromPerson($person);
    }
}
