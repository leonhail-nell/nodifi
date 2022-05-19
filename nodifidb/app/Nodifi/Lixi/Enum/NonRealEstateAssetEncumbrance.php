<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self charge()
 * @method static self lease()
 * @method static self noneDisclosed()
 * @method static self notKnown()
 * @method static self other()
 * @method static self warrant()
 * @method static self writ()
 *
 * @method static bool isCharge(int|string $value = null)
 * @method static bool isLease(int|string $value = null)
 * @method static bool isNoneDisclosed(int|string $value = null)
 * @method static bool isNotKnown(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isWarrant(int|string $value = null)
 * @method static bool isWrit(int|string $value = null)
 */
class NonRealEstateAssetEncumbrance extends Enum
{
    protected static function values(): array
    {
        return [
            'charge' => 'Charge',
            'lease' => 'Lease',
            'noneDisclosed' => 'None Disclosed',
            'notKnown' => 'Not Known',
            'other' => 'Other',
            'warrant' => 'Warrant',
            'writ' => 'Writ',
        ];
    }
}
