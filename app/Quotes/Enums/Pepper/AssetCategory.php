<?php

declare(strict_types=1);

namespace App\Quotes\Enums\Pepper;

enum AssetCategory: string
{
    case Prime = 'PRIME';

    case Secondary = 'SECONDARY';

    case Tertiary = 'TERTIARY';

    public function toRateChart(): string
    {
        return match ($this) {
            self::Prime => 'A',
            self::Secondary => 'B',
            self::Tertiary => 'C',
        };
    }
}
