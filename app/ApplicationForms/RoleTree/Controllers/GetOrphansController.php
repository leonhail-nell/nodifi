<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\OrphanEntityData;
use App\Models\Application\Application;
use Illuminate\Support\Collection;

final readonly class GetOrphansController
{
    public function __invoke(Application $application)
    {
        $orphanedPeople = $application
            ->people
            ->filter->isOrphan()
            ->map(fn ($person) => OrphanEntityData::fromPerson($person));

        $orphanedBusinesses = $application
            ->businesses
            ->filter->isOrphan()
            ->map(fn ($business) => OrphanEntityData::fromBusiness($business));

        $combined = Collection::make($orphanedPeople)
            ->merge($orphanedBusinesses)
            ->values();

        return OrphanEntityData::collection($combined);
    }
}
