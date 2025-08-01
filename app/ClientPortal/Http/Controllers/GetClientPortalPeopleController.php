<?php

declare(strict_types=1);

namespace App\ClientPortal\Http\Controllers;

use App\ClientPortal\Data\Responses\ClientPortalPeopleData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;

class GetClientPortalPeopleController extends Controller
{
    public function __invoke(Application $application)
    {
        return $application
            ->peopleOnPartTree()
            ->map(fn (Person $person) => ClientPortalPeopleData::fromPerson($person))
            ->sortBy('name')
            ->values();
    }
}
