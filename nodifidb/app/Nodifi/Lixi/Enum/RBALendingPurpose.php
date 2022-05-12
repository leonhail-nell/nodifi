<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self construction()
 * @method static self furtherAdvance()
 * @method static self other()
 * @method static self purchaseExistingDwelling()
 * @method static self purchaseNewDwelling()
 * @method static self purchaseOther()
 * @method static self refinance()
 *
 * @method static self isConstruction(int|string $value = null)
 * @method static self isFurtherAdvance(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isPurchaseExistingDwelling(int|string $value = null)
 * @method static self isPurchaseNewDwelling(int|string $value = null)
 * @method static self isPurchaseOther(int|string $value = null)
 * @method static self isRefinance(int|string $value = null)
 */
class RBALendingPurpose extends Enum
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
