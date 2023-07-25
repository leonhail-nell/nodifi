<?php

declare(strict_types=1);

namespace App\Nodifi\Enum;

use ArchTech\Enums\Values;

enum FuelType: string
{
    use Values;

    case Diesel = 'Diesel';

    case Electric = 'Electric';

    case Hybrid = 'Hybrid';

    case Petrol = 'Petrol';

    case PlugInHybridElectric = 'Plug-in Hybrid Electric';
}
