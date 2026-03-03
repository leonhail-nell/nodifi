<?php

declare(strict_types=1);

namespace App\Autograb\Http\Controllers;

use App\Autograb\Autograb;
use Illuminate\Http\Request;

final class GetVehicleByVinController
{
    public function __invoke(Request $request, string $vin, Autograb $autograb)
    {
        return $autograb->forUser($request->authenticatedUser()->id)->vehicles()->getByVin($vin);
    }
}
