<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Expense;
use Spatie\Enum\Enum;

/**
 * @method static self rent()
 * @method static self otherExpense()
 * @method static self otherOperatingExpense()
 * @method static self superannuation()
 * @method static self taxationExpense()
 * @method static self childSupport()
 * @method static bool isRent(int|string $value = null)
 * @method static bool isOtherExpense(int|string $value = null)
 * @method static bool isOtherOperatingExpense(int|string $value = null)
 * @method static bool isSuperannuation(int|string $value = null)
 * @method static bool isTaxationExpense(int|string $value = null)
 * @method static bool isChildSupport(int|string $value = null)
 */
class ExpenseType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            Expense::accommodationExpense()->value => static::rent()->value,
            Expense::cardCreditPayment()->value => static::otherExpense()->value,
            Expense::loanPaymentOther()->value => static::otherExpense()->value,
            Expense::loanPaymentPropertyInvestment()->value => static::otherExpense()->value,
            Expense::otherExpense()->value => static::otherExpense()->value,
            Expense::loanPaymentAssetFinance()->value => static::otherExpense()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Expense::class;
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'rent' => 'rent',
            'otherExpense' => 'other_expense',
            'otherOperatingExpense' => 'other_operating_expense',
            'superannuation' => 'superannuation',
            'taxationExpense' => 'taxation_expense',
            'childSupport' => 'child_support',
        ];
    }
}
