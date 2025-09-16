<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Http\Controllers;

use App\Enablement\DirectIntegrations\Actions\ResolveSupportedDirectIntegrations;
use App\Enablement\DirectIntegrations\Data\Responses\ValidationData;
use App\Models\Application\Application;
use App\Nodifi\Support\Specifications\Services\Specification;
use Illuminate\Validation\ValidationException;

class GetValidationController
{
    public function __invoke(
        Application $application,
        Specification $specification,
        ResolveSupportedDirectIntegrations $resolveSupportedDirectIntegrations,
    ) {
        $spec = collect($resolveSupportedDirectIntegrations->__invoke())
            ->filter->isSupportedBy($application)
            ->map->specification($application)
            ->filter()
            ->first();

        throw_if(
            condition: is_null($spec),
            exception: ValidationException::withMessages([
                'application' => 'Application does not support lender submission validation.',
            ]),
        );

        return ValidationData::fromSpecificationResult(
            application: $application,
            result: $specification->run($spec),
        );
    }
}
