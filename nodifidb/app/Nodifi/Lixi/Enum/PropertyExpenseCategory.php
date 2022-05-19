<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self bodyCorporateFeesStrataFeesAndLandTax()
 * @method static self runningCosts()
 *
 * @method static bool isBodyCorporateFeesStrataFeesAndLandTax(int|string $value = null)
 * @method static bool isRunningCosts(int|string $value = null)
 */
class PropertyExpenseCategory extends Enum
{
    protected static function values(): array
    {
        return [
            'bodyCorporateFeesStrataFeesAndLandTax' => 'Body Corporate Fees, Strata Fees and Land Tax',
            'runningCosts' => 'Running Costs',
        ];
    }
}
