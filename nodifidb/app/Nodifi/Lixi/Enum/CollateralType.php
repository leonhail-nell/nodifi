<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self commercial()
 * @method static self consumer()
 *
 * @method static bool isCommercial(int|string $value = null)
 * @method static bool isConsumer(int|string $value = null)
 */
class CollateralType extends Enum
{
    protected static function values(): array
    {
        return [
            'commercial' => 'Commercial',
            'consumer' => 'Consumer',
        ];
    }
}
