<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self equal()
 * @method static self notSpecified()
 * @method static self specified()
 *
 * @method static self isEqual(int|string $value = null)
 * @method static self isNotSpecified(int|string $value = null)
 * @method static self isSpecified(int|string $value = null)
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
