<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedConsumer\Enums;

use App\Nodifi\Enum\Values\Condition;

enum AssetCondition: string
{
    case New = 'New';

    case Used = 'Used';

    public static function fromVehicleCondition(?Condition $vehicleCondition): self
    {
        return $vehicleCondition?->isNew() ? self::New : self::Used;
    }
}
