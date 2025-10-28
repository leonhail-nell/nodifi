<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self solveCustomerRate()
 * @method static self solveBrokerageAmount()
 * @method static self solveBrokerageNpv()
 * @method static bool isSolveCustomerRate(int|string $value = null)
 * @method static bool isSolveBrokerageAmount(int|string $value = null)
 * @method static bool isSolveBrokerageNpv(int|string $value = null)
 */
class SolveFor extends BaseEnum
{
    protected static function values(): array
    {
        return [
            'solveCustomerRate' => 'SOLVE_CUSTOMER_RATE',
            'solveBrokerageAmount' => 'SOLVE_BROKERAGE_AMOUNT',
            'solveBrokerageNpv' => 'SOLVE_BROKERAGE_NPV',
        ];
    }
}
