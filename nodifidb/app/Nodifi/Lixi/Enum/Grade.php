<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self nearPrime()
 * @method static self prime()
 *
 * @method static bool isNearPrime(int|string $value = null)
 * @method static bool isPrime(int|string $value = null)
 */
class Grade extends Enum
{
    protected static function values(): array
    {
        return [
            'nearPrime' => 'Near Prime',
            'prime' => 'Prime',
        ];
    }
}
