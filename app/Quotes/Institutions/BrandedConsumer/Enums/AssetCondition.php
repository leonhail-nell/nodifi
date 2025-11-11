<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedConsumer\Enums;

use App\Nodifi\Enum\Values\Condition;

enum AssetCondition: string
{
    case New = 'New';

    case UsedZeroToFourYears = 'Used 0-4';

    case UsedFiveToNineYears = 'Used 5-9';

    case UsedMoreThanNineYears = 'Used >9';

    public static function fromVehicleConditionAndAge(?Condition $vehicleCondition, int $securityAge): self
    {
        return match (true) {
            $vehicleCondition?->isNew() => self::New,
            $securityAge < 5 => self::UsedZeroToFourYears,
            $securityAge < 10 => self::UsedFiveToNineYears,
            default => self::UsedMoreThanNineYears,
        };
    }
}
