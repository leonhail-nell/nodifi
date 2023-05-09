<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self citizen()
 * @method static self pr()
 * @method static self other()
 * @method static bool isCitizen(int|string $value = null)
 * @method static bool isPr(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class ResidencyStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'citizen' => 'Citizen',
            'pr' => 'PR',
            'other' => 'Other',
        ];
    }
}
