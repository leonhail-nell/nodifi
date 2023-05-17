<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self ahead()
 * @method static self minimum()
 * @method static self behind()
 * @method static self completely()
 * @method static bool isAhead(int|string $value = null)
 * @method static bool isMinimum(int|string $value = null)
 * @method static bool isBehind(int|string $value = null)
 * @method static bool isCompletely(int|string $value = null)
 */
class CreditCardPayment extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return static::values();
    }
}
