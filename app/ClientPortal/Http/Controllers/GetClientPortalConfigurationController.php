<?php

declare(strict_types=1);

namespace App\ClientPortal\Http\Controllers;

use App\ClientPortal\Data\Responses\ClientPortalConfigurationData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;

class GetClientPortalConfigurationController extends Controller
{
    public function __invoke(Application $application, Person $person)
    {
        return ClientPortalConfigurationData::fromPerson($person);
    }
}
