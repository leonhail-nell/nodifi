<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self blue()
 * @method static self green()
 * @method static self yellow()
 *
 * @method static bool isBlue(int|string $value = null)
 * @method static bool isGreen(int|string $value = null)
 * @method static bool isYellow(int|string $value = null)
 */
class MedicareCardColour extends Enum
{
    protected static function values(): array
    {
        return [
            'blue' => 'Blue',
            'green' => 'Green',
            'yellow' => 'Yellow',
        ];
    }
}
