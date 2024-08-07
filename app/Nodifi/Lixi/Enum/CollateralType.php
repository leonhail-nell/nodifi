<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self commercial()
 * @method static self consumer()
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
