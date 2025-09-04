<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Autopay\Enums;

use App\Nodifi\Enum\Values\Condition;

enum VehicleAgeRange: string
{
    case New = 'New';

    case ZeroToFiveYears = '0-5';

    case ZeroToNineYears = '0-9';

    case OverTenYears = '10+';

    public static function fromVehicleConditionAndAge(?Condition $condition, float $vehicleAge): self
    {
        return match (true) {
            $condition?->isNew() => self::New,
            $vehicleAge <= 5 => self::ZeroToFiveYears,
            $vehicleAge <= 9 => self::ZeroToNineYears,
            default => self::OverTenYears,
        };
    }
}
