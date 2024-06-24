<?php

declare(strict_types=1);

namespace App\Enums\Quote;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ElectricVehicle: string
{
    case No = 'No';

    case FullElectric = 'Full Electric';

    case PHEV = 'Plug-in Hybrid';
}
