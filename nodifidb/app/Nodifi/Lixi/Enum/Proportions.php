<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self equal()
 * @method static self notSpecified()
 * @method static self specified()
 *
 * @method static bool isEqual(int|string $value = null)
 * @method static bool isNotSpecified(int|string $value = null)
 * @method static bool isSpecified(int|string $value = null)
 */
class Proportions extends Enum
{
    protected static function values(): array
    {
        return [
            'equal' => 'Equal',
            'notSpecified' => 'Not Specified',
            'specified' => 'Specified',
        ];
    }
}
