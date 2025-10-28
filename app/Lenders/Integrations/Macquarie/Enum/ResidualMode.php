<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self savings()
 * @method static self tradeLnOrSell()
 * @method static self refinance()
 * @method static self others()
 * @method static bool isSavings(int|string $value = null)
 * @method static bool isTradeLnOrSell(int|string $value = null)
 * @method static bool isRefinance(int|string $value = null)
 * @method static bool isOthers(int|string $value = null)
 */
class ResidualMode extends BaseEnum
{
    protected static function values(): array
    {
        return [
            'savings' => 'SAVINGS',
            'tradeLnOrSell' => 'TRADE_lN_OR_SELL',
            'refinance' => 'REFINANCE',
            'others' => 'OTHERS',
        ];
    }
}
