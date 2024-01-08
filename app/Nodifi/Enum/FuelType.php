<?php

declare(strict_types=1);

namespace App\Nodifi\Enum;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Values;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum FuelType: string
{
    use Values;

    case Diesel = 'Diesel';

    case Electric = 'Electric';

    case Hybrid = 'Hybrid';

    case Petrol = 'Petrol';

    case PlugInHybridElectric = 'Plug-in Hybrid Electric';
}
