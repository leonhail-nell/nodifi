<?php

declare(strict_types=1);

namespace App\Autograb\Http\Controllers;

use App\Autograb\Autograb;
use App\Autograb\Http\Requests\AutograbValuationRequest;

final class PredictValuationController
{
    public function __invoke(AutograbValuationRequest $request, Autograb $autograb)
    {
        return $autograb->forUser($request->authenticatedUser()->id)->vehicles()->valuate(
            vehicleId: $request->validated('vehicle_id'),
            kms: $request->validated('kms'),
            conditionScore: $request->validated('condition_score'),
            state: $request->validated('state'),
            stateForPricing: $request->validated('state_for_pricing'),
            vin: $request->validated('vin'),
            rego: $request->validated('rego'),
        );
    }
}
