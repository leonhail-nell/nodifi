<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self bodyCorporateFeesStrataFeesAndLandTax()
 * @method static self interestExpense()
 * @method static self runningCosts()
 * @method static bool isBodyCorporateFeesStrataFeesAndLandTax(int|string $value = null)
 * @method static bool isInterestExpense(int|string $value = null)
 * @method static bool isRunningCosts(int|string $value = null)
 */
class PropertyExpenseCategory extends Enum
{
    protected static function values(): array
    {
        return [
            'bodyCorporateFeesStrataFeesAndLandTax' => 'Body Corporate Fees, Strata Fees and Land Tax',
            'interestExpense' => 'Interest Expense',
            'runningCosts' => 'Running Costs',
        ];
    }
}
