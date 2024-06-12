<?php

declare(strict_types=1);

namespace App\Enums\Quote;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum AssetTypeHeavyVehicle: string
{
    case Bus = 'Bus';

    case Crane = 'Crane';

    case PrimeMover = 'Prime Mover';

    case RigidTruck45t = 'Rigid Truck (> 4.5t)';

    case TrailerTruck = 'Trailer (truck)';
}
