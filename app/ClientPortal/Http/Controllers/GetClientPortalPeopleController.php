<?php

declare(strict_types=1);

namespace App\ClientPortal\Http\Controllers;

use App\ClientPortal\Data\Responses\ClientPortalPeopleData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;

final class GetClientPortalPeopleController extends Controller
{
    public function __invoke(Application $application)
    {
        return $application->peopleOnPartTree()
            ->concat($application->fact_find_applicants)
            ->unique('id')
            ->map(ClientPortalPeopleData::fromPerson(...))
            ->sortBy('name')
            ->values();
    }
}
