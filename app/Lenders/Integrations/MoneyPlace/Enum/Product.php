<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self unsecured()
 * @method static self secured()
 * @method static bool isUnsecured(int|string $value = null)
 * @method static bool isSecured(int|string $value = null)
 */
class Product extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return static::values();
    }
}
