<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self construction()
 * @method static self furtherAdvance()
 * @method static self other()
 * @method static self purchaseExistingDwelling()
 * @method static self purchaseNewDwelling()
 * @method static self purchaseOther()
 * @method static self refinance()
 *
 * @method static bool isConstruction(int|string $value = null)
 * @method static bool isFurtherAdvance(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPurchaseExistingDwelling(int|string $value = null)
 * @method static bool isPurchaseNewDwelling(int|string $value = null)
 * @method static bool isPurchaseOther(int|string $value = null)
 * @method static bool isRefinance(int|string $value = null)
 */
class RbaLendingPurpose extends Enum
{
    protected static function values(): array
    {
        return [
            'construction' => 'Construction',
            'furtherAdvance' => 'Further Advance',
            'other' => 'Other',
            'purchaseExistingDwelling' => 'Purchase - Existing Dwelling',
            'purchaseNewDwelling' => 'Purchase - New Dwelling',
            'purchaseOther' => 'Purchase - Other',
            'refinance' => 'Refinance',
        ];
    }
}
