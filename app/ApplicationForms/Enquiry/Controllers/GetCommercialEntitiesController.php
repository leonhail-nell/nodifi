<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Enquiry\Data\Responses\PrimaryBorrowerData;
use App\Enums\Applications\ApplicationFormType;
use App\Features\CommercialSoleTrader;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Support\PartTree\PartTree;
use Illuminate\Http\Request;

final readonly class GetCommercialEntitiesController
{
    public function __invoke(
        Request $request,
        Application $application,
    ) {
        $availableEntities = $application->businesses->reject->isPrimaryBusiness();

        if ($application->application_form_type === ApplicationFormType::Commercial && $request->authenticatedUser()->features()->active(CommercialSoleTrader::class)) {
            $availableEntities = $availableEntities->concat(
                PartTree::make($application)
                    ->specialPurposeVehicles()
                    ->filter(fn ($part) => $part->child instanceof Person)
                    ->pluck('child')
            );
        }

        return $availableEntities
            ->map(PrimaryBorrowerData::tryFrom(...))
            ->sortBy('name')
            ->values();
    }
}
