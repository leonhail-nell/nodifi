<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self bodyCorporateFeesStrataFeesandLandTax()
 * @method static self runningCosts()
 *
 * @method static self isBodyCorporateFeesStrataFeesandLandTax(int|string $value = null)
 * @method static self isRunningCosts(int|string $value = null)
 */
class PropertyExpenseCategory extends Enum
{
    protected static function values(): array
    {
        return [
            'bodyCorporateFeesStrataFeesandLandTax' => 'Body Corporate Fees, Strata Fees and Land Tax',
            'runningCosts' => 'Running Costs',
        ];
    }
}
