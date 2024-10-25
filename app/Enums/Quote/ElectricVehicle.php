<?php

declare(strict_types=1);

namespace App\Enums\Quote;

use App\Nodifi\Enum\FuelType;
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

    public static function fromFuelType(?FuelType $fuelType): self
    {
        return match ($fuelType) {
            FuelType::Electric => self::FullElectric,
            FuelType::Hybrid,
            FuelType::PlugInHybridElectric => self::PHEV,
            default => ElectricVehicle::No,
        };
    }
}
