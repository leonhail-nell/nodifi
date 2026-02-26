<?php

declare(strict_types=1);

namespace App\Autograb\Http\Controllers;

use App\Autograb\Autograb;

final class GetVehicleByVinController
{
    public function __invoke(string $vin, Autograb $autograb)
    {
        return $autograb->vehicles()->getByVin($vin);
    }
}
