<?php

declare(strict_types=1);

namespace App\Autograb\Http\Controllers;

use App\Autograb\Autograb;
use App\Autograb\Http\Requests\AutograbRegoSearchRequest;

final class GetVehicleByRegoController
{
    public function __invoke(AutograbRegoSearchRequest $request, string $rego, Autograb $autograb)
    {
        return $autograb->forUser($request->authenticatedUser()->id)->vehicles()->getByRego(
            rego: $rego,
            state: $request->validated('state'),
        );
    }
}
