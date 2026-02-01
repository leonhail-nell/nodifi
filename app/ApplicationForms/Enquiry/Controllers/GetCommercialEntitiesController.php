<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Data\Responses\BorrowerData;
use App\Enums\Applications\ApplicationFormType;
use App\Models\Application\Application;
use App\Models\Application\Person;

final readonly class GetCommercialEntitiesController
{
    public function __invoke(
        Application $application,
    ) {
        $availableEntities = $application->businesses->reject->isPrimaryBusiness();

        if ($application->application_form_type === ApplicationFormType::Commercial) {
            $availableEntities = $availableEntities->concat(
                ($application->loan?->specialPurposeVehicles() ?: collect())
                    ->filter(fn ($part) => $part->child instanceof Person)
                    ->pluck('child')
            );
        }

        return $availableEntities
            ->map(BorrowerData::tryFrom(...))
            ->sortBy('name')
            ->values();
    }
}
