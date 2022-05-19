<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self basicLivingExpenses()
 * @method static self discretionaryLivingExpenses()
 * @method static self other()
 *
 * @method static bool isBasicLivingExpenses(int|string $value = null)
 * @method static bool isDiscretionaryLivingExpenses(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class OtherExpenseCategory extends Enum
{
    protected static function values(): array
    {
        return [
            'basicLivingExpenses' => 'Basic Living Expenses',
            'discretionaryLivingExpenses' => 'Discretionary Living Expenses',
            'other' => 'Other',
        ];
    }
}
