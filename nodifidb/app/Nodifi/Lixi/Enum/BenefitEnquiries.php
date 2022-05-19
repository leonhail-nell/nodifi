<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self other()
 * @method static self proportionInAssetsPurchased()
 * @method static self repayDebtsOrOtherObligations()
 *
 * @method static bool isOther(int|string $value = null)
 * @method static bool isProportionInAssetsPurchased(int|string $value = null)
 * @method static bool isRepayDebtsOrOtherObligations(int|string $value = null)
 */
class BenefitEnquiries extends Enum
{
    protected static function values(): array
    {
        return [
            'other' => 'Other',
            'proportionInAssetsPurchased' => 'Proportion in Assets Purchased',
            'repayDebtsOrOtherObligations' => 'Repay Debts or Other Obligations',
        ];
    }
}
