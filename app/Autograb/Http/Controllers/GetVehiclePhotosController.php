<?php

declare(strict_types=1);

namespace App\Autograb\Http\Controllers;

use App\Autograb\Autograb;
use Illuminate\Http\Request;

final class GetVehiclePhotosController
{
    public function __invoke(Request $request, string $vehicleId, Autograb $autograb)
    {
        return $autograb->forUser($request->authenticatedUser()->id)->vehicles()->photos($vehicleId);
    }
}
