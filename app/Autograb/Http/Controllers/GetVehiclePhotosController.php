<?php

declare(strict_types=1);

namespace App\Autograb\Http\Controllers;

use App\Autograb\Autograb;

final class GetVehiclePhotosController
{
    public function __invoke(string $vehicleId, Autograb $autograb)
    {
        return $autograb->vehicles()->photos($vehicleId);
    }
}
