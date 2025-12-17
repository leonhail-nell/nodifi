<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\Data\Responses\BorrowerData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\Person;
use App\Nodifi\Support\PartTree\PartTree;

final readonly class GetAvailableBorrowersForScenarioEntity
{
    public function __invoke(
        Application $application,
        CommercialScenario $commercialScenario,
    ) {
        $entitiesAlreadyUsed = $commercialScenario
            ->commercialScenarioEntities
            ->map->entity
            ->filter()
            ->values();

        return PartTree::make($application)
            ->businesses()
            ->concat($application
                ->loanOrFail()
                ->childParts
                ->filter->isPeople()
                ->reject->isKeyContact()
                ->map->child
                ->values()
            )
            ->reject(fn (Person|Business $entity) => $entitiesAlreadyUsed->contains($entity))
            ->sortBy('name')
            ->values()
            ->map(BorrowerData::fromEntity(...));
    }
}
