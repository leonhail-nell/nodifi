<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\Enum;

use App\Models\Application\Loan;
use Spatie\Enum\Enum;

/**
 * @method static self tradeIn()
 * @method static self cash(),
 * @method static self refinance()
 * @method static bool isTradeIn(int|string $value = null)
 * @method static bool isCash(int|string $value = null),
 * @method static bool isRefinance(int|string $value = null)
 */
class BalloonPaymentMethod extends Enum
{
    public static function fromLoan(Loan $loan): ?BalloonPaymentMethod
    {
        return static::tryFrom($loan->lender_plenti_customer_paid_method_when_loan_due);
    }

    protected static function values(): array
    {
        return [
            'tradeIn' => 'TradeIn',
            'cash' => 'Cash',
            'refinance' => 'Refinance',
        ];
    }
}
