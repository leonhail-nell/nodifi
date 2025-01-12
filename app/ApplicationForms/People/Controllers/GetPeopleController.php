<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Data\Responses\PersonData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;

class GetPeopleController extends Controller
{
    public function __invoke(Application $application)
    {
        return PersonData::collection($application->people);
    }
}
