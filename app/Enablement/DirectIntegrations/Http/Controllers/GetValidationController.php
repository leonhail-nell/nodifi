<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Http\Controllers;

use App\Enablement\DirectIntegrations\Data\Responses\ValidationData;
use App\Enablement\DirectIntegrations\Support\SupportedDirectIntegration;
use App\Models\Application\Application;
use App\Nodifi\Support\Specifications\Services\Specification;

class GetValidationController
{
    public function __invoke(
        Application $application,
        Specification $specification,
        SupportedDirectIntegration $supportedDirectIntegration,
    ) {
        $spec = $supportedDirectIntegration->specification($application);

        // The specification will traverse much of the application model. Here
        // we eager load as much as possible to prevent extraneous
        // database queries.
        $application->load([
            'loan.childParts.child',
            'purchases',
            'people.kind',
            'people.parentParts',
            'people.incomes.address',
            'people.occupancies.address',
            'people.employments.address',
            'people.assets.people',
            'people.liabilities.people',
            'people.liabilities.expenses',
        ]);

        return ValidationData::fromSpecificationResult(
            application: $application,
            result: filled($spec) ? $specification->run($spec) : null,
        );
    }
}
