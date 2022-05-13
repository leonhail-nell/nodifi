<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self commercial()
 * @method static self consumer()
 *
 * @method static self isCommercial(int|string $value = null)
 * @method static self isConsumer(int|string $value = null)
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
