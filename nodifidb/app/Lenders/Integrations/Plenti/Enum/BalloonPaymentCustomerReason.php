<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\Enum;

use App\Models\Application\Loan;
use Spatie\Enum\Enum;

/**
 * @method static self lowerMonthlyPayment()
 * @method static self plannedUpgradeOfVehicle(),
 * @method static self other()
 * @method static bool isLowerMonthlyPayment(int|string $value = null)
 * @method static bool isPlannedUpgradeOfVehicle(int|string $value = null),
 * @method static bool isOther(int|string $value = null)
 */
class BalloonPaymentCustomerReason extends Enum
{
    public static function fromLoan(Loan $loan): BalloonPaymentCustomerReason
    {
        return static::tryFrom($loan->lender_plenti_customer_reason) ?: static::other();
    }

    protected static function values(): array
    {
        return [
            'lowerMonthlyPayment' => 'LowerMonthlyPayment',
            'plannedUpgradeOfVehicle' => 'PlannedUpgradeOfVehicle',
            'other' => 'Other',
        ];
    }
}
