<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self broker()
 * @method static self direct()
 * @method static bool isBroker(int|string $value = null)
 * @method static bool isDirect(int|string $value = null)
 */
class Channel extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return static::values();
    }
}
