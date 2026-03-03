<?php

declare(strict_types=1);

namespace App\Autograb\Enums;

enum AutograbRequestType: string
{
    case Valuation = 'valuation';

    case VehicleDetail = 'vehicle_detail';

    case VehiclePhoto = 'vehicle_photo';
}
