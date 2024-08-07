<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self balance()
 * @method static self limit()
 * @method static bool isBalance(int|string $value = null)
 * @method static bool isLimit(int|string $value = null)
 */
class CalculationBasis extends Enum
{
    protected static function values(): array
    {
        return [
            'balance' => 'Balance',
            'limit' => 'Limit',
        ];
    }
}
