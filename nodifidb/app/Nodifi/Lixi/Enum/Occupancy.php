<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self nonOwner()
 * @method static self ownerPrimary()
 * @method static self ownerSecondary()
 *
 * @method static self isNonOwner(int|string $value = null)
 * @method static self isOwnerPrimary(int|string $value = null)
 * @method static self isOwnerSecondary(int|string $value = null)
 */
class Occupancy extends Enum
{
    protected static function values(): array
    {
        return [
            'nonOwner' => 'Non Owner',
            'ownerPrimary' => 'Owner Primary',
            'ownerSecondary' => 'Owner Secondary',
        ];
    }
}
