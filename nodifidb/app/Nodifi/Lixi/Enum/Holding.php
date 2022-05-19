<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self companyShare()
 * @method static self jointTenants()
 * @method static self sole()
 * @method static self tennantCommonInEqualShares()
 * @method static self tennantCommonInSharesOf()
 * @method static self timeShare()
 *
 * @method static bool isCompanyShare(int|string $value = null)
 * @method static bool isJointTenants(int|string $value = null)
 * @method static bool isSole(int|string $value = null)
 * @method static bool isTennantCommonInEqualShares(int|string $value = null)
 * @method static bool isTennantCommonInSharesOf(int|string $value = null)
 * @method static bool isTimeShare(int|string $value = null)
 */
class Holding extends Enum
{
    protected static function values(): array
    {
        return [
            'companyShare' => 'Company Share',
            'jointTenants' => 'Joint Tenants',
            'sole' => 'Sole',
            'tennantCommonInEqualShares' => 'Tennant Common in Equal Shares',
            'tennantCommonInSharesOf' => 'Tennant Common in Shares of',
            'timeShare' => 'Time Share',
        ];
    }
}
