<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self amount()
 * @method static self rate()
 * @method static bool isAmount(int|string $value = null)
 * @method static bool isRate(int|string $value = null)
 */
class BrokerageType extends BaseEnum
{
    protected static function values(): array
    {
        return [
            'amount' => 'AMOUNT',
            'rate' => 'RATE',
        ];
    }
}
