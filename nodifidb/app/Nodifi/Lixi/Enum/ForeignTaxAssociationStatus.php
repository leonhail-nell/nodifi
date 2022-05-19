<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self fullyProvided()
 * @method static self none()
 * @method static self notProvided()
 *
 * @method static bool isFullyProvided(int|string $value = null)
 * @method static bool isNone(int|string $value = null)
 * @method static bool isNotProvided(int|string $value = null)
 */
class ForeignTaxAssociationStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'fullyProvided' => 'Fully Provided',
            'none' => 'None',
            'notProvided' => 'Not Provided',
        ];
    }
}
