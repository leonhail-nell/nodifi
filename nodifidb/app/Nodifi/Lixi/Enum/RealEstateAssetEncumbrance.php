<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self caveat()
 * @method static self charge()
 * @method static self covenant()
 * @method static self easement()
 * @method static self fiFa()
 * @method static self landTaxCharge()
 * @method static self lease()
 * @method static self memorial()
 * @method static self mortgage()
 * @method static self noneDisclosed()
 * @method static self notKnown()
 * @method static self other()
 * @method static self warrant()
 * @method static self writ()
 *
 * @method static bool isCaveat(int|string $value = null)
 * @method static bool isCharge(int|string $value = null)
 * @method static bool isCovenant(int|string $value = null)
 * @method static bool isEasement(int|string $value = null)
 * @method static bool isFiFa(int|string $value = null)
 * @method static bool isLandTaxCharge(int|string $value = null)
 * @method static bool isLease(int|string $value = null)
 * @method static bool isMemorial(int|string $value = null)
 * @method static bool isMortgage(int|string $value = null)
 * @method static bool isNoneDisclosed(int|string $value = null)
 * @method static bool isNotKnown(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isWarrant(int|string $value = null)
 * @method static bool isWrit(int|string $value = null)
 */
class RealEstateAssetEncumbrance extends Enum
{
    protected static function values(): array
    {
        return [
            'caveat' => 'Caveat',
            'charge' => 'Charge',
            'covenant' => 'Covenant',
            'easement' => 'Easement',
            'fiFa' => 'FiFa',
            'landTaxCharge' => 'Land Tax Charge',
            'lease' => 'Lease',
            'memorial' => 'Memorial',
            'mortgage' => 'Mortgage',
            'noneDisclosed' => 'None Disclosed',
            'notKnown' => 'Not Known',
            'other' => 'Other',
            'warrant' => 'Warrant',
            'writ' => 'Writ',
        ];
    }
}
