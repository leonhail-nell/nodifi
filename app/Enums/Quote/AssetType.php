<?php

declare(strict_types=1);

namespace App\Enums\Quote;

enum AssetType: string
{
    case MotorVehicle = 'Motor Vehicle';

    case LeisureGoods = 'Leisure Goods';

    case HeavyVehicles = 'Heavy Vehicles';

    case AgriculturalMachinery = 'AgriculturalMachinery';

    case YellowGoods = 'YellowGoods';

    case OtherEquipment = 'OtherEquipment';
}
