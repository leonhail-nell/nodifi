<?php

declare(strict_types=1);

namespace App\Enums\Quote;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum AssetType: string
{
    case MotorVehicle = 'Motor Vehicle';

    case LeisureGoods = 'Leisure Goods';

    case HeavyVehicles = 'Heavy Vehicles';

    case AgriculturalMachinery = 'Agricultural Machinery';

    case YellowGoods = 'Yellow Goods';

    case OtherEquipment = 'Other Equipment';
}
