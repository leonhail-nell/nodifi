<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self nonOwner()
 * @method static self ownerPrimary()
 * @method static self ownerSecondary()
 *
 * @method static bool isNonOwner(int|string $value = null)
 * @method static bool isOwnerPrimary(int|string $value = null)
 * @method static bool isOwnerSecondary(int|string $value = null)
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
