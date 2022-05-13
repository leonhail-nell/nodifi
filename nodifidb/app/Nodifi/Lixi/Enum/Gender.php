<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self female()
 * @method static self male()
 * @method static self nonBinary()
 * @method static self undisclosed()
 *
 * @method static bool isFemale(int|string $value = null)
 * @method static bool isMale(int|string $value = null)
 * @method static bool isNonBinary(int|string $value = null)
 * @method static bool isUndisclosed(int|string $value = null)
 */
class Gender extends Enum
{
    protected static function values(): array
    {
        return [
            'female' => 'Female',
            'male' => 'Male',
            'nonBinary' => 'Non-binary',
            'undisclosed' => 'Undisclosed',
        ];
    }
}
