<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Dynamoney\Enums;

use App\Nodifi\Enum\Values\Condition;

enum VehicleAge: string
{
    case NewZeroToTwoYears = 'New (0-2)Years';

    case UsedOverThreeYears = 'Used (3+)Years';

    case New = 'New';

    case Used = 'Used';

    public static function fromAssetAge(float $assetAge): self
    {
        return $assetAge <= 2 ? self::NewZeroToTwoYears : self::UsedOverThreeYears;
    }

    public static function fromVehicleCondition(?Condition $vehicleCondition): self
    {
        return $vehicleCondition?->isNew() ? self::New : self::Used;
    }
}
