<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self net()
 * @method static self gross()
 * @method static bool isNet(int|string $value = null)
 * @method static bool isGross(int|string $value = null)
 */
class ProfitType extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return static::values();
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'net' => 'Net',
            'gross' => 'Gross',
        ];
    }
}
