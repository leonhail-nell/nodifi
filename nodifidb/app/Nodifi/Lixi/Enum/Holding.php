<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self companyShare()
 * @method static self jointTenants()
 * @method static self sole()
 * @method static self tennantCommoninEqualShares()
 * @method static self tennantCommoninSharesof()
 * @method static self timeShare()
 *
 * @method static self isCompanyShare(int|string $value = null)
 * @method static self isJointTenants(int|string $value = null)
 * @method static self isSole(int|string $value = null)
 * @method static self isTennantCommoninEqualShares(int|string $value = null)
 * @method static self isTennantCommoninSharesof(int|string $value = null)
 * @method static self isTimeShare(int|string $value = null)
 */
class Holding extends Enum
{
    protected static function values(): array
    {
        return [
            'companyShare' => 'Company Share',
            'jointTenants' => 'Joint Tenants',
            'sole' => 'Sole',
            'tennantCommoninEqualShares' => 'Tennant Common in Equal Shares',
            'tennantCommoninSharesof' => 'Tennant Common in Shares of',
            'timeShare' => 'Time Share',
        ];
    }
}
