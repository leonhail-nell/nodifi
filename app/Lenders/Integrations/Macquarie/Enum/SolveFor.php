<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self solveCustomerRate()
 * @method static self solveBrokerageAmount()
 * @method static self solveBrokerageNpv()
 * @method static bool isSolveCustomerRate(int|string $value = null)
 * @method static bool isSolveBrokerageAmount(int|string $value = null)
 * @method static bool isSolveBrokerageNpv(int|string $value = null)
 */
class SolveFor extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            //
        ];
    }

    public function nodifiEnum(): string
    {
        return '';
    }

    protected static function values(): array
    {
        return [
            'solveCustomerRate' => 'SOLVE_CUSTOMER_RATE',
            'solveBrokerageAmount' => 'SOLVE_BROKERAGE_AMOUNT',
            'solveBrokerageNpv' => 'SOLVE_BROKERAGE_NPV',
        ];
    }
}
