<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\WisrAuto\Enums;

enum AgeRange: string
{
    case ZeroToOneYears = '0-1 years';

    case TwoToFourYears = '2-4 years';

    case FiveToSevenYears = '5-7 years';

    case EightToTwelveYears = '8-12 years';

    public static function fromVehicleAge(int $vehicleAge): self
    {
        return match (true) {
            $vehicleAge >= 8 => self::EightToTwelveYears,
            $vehicleAge >= 5 => self::FiveToSevenYears,
            $vehicleAge >= 2 => self::TwoToFourYears,
            default => self::ZeroToOneYears,
        };
    }
}
