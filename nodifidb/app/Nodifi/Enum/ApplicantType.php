<?php

namespace App\Nodifi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self business()
 * @method static self person()
 * @method static bool isBusiness(int|string $value = null)
 * @method static bool isPerson(int|string $value = null)
 */
class ApplicantType extends Enum
{
    protected static function values(): array
    {
        return [
            'business' => 'businesses',
            'person' => 'people',
        ];
    }
}
