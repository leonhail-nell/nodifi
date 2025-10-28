<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self individualPayg()
 * @method static self individualSoleTrader()
 * @method static bool isIndividualPayg(int|string $value = null)
 * @method static bool isIndividualSoleTrader(int|string $value = null)
 */
class FinancialStatementApplication extends BaseEnum
{
    protected static function values(): array
    {
        return [
            'individualPayg' => 'INDIVIDUAL PAYG',
            'individualSoleTrader' => 'INDIVIDUALSOLE TRADER',
        ];
    }
}
