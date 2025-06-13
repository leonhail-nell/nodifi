<?php

declare(strict_types=1);

namespace App\Quotes\Enums\Pepper;

enum AssetCategory: string
{
    case Primary = 'PRIMARY';

    case Secondary = 'SECONDARY';

    case Tertiary = 'TERTIARY';

    public function toRateChart(): string
    {
        return match ($this) {
            self::Primary => 'A',
            self::Secondary => 'B',
            self::Tertiary => 'C',
        };
    }
}
