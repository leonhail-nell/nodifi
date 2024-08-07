<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self companyShare()
 * @method static self crownLandAdministrator()
 * @method static self executorOfTheWill()
 * @method static self jointTenants()
 * @method static self jointTenantsInterSe()
 * @method static self other()
 * @method static self pastoralLease()
 * @method static self sole()
 * @method static self tennantCommonInEqualShares()
 * @method static self tennantCommonInSharesOf()
 * @method static self timeShare()
 * @method static self trustee()
 * @method static self unknown()
 * @method static bool isCompanyShare(int|string $value = null)
 * @method static bool isCrownLandAdministrator(int|string $value = null)
 * @method static bool isExecutorOfTheWill(int|string $value = null)
 * @method static bool isJointTenants(int|string $value = null)
 * @method static bool isJointTenantsInterSe(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPastoralLease(int|string $value = null)
 * @method static bool isSole(int|string $value = null)
 * @method static bool isTennantCommonInEqualShares(int|string $value = null)
 * @method static bool isTennantCommonInSharesOf(int|string $value = null)
 * @method static bool isTimeShare(int|string $value = null)
 * @method static bool isTrustee(int|string $value = null)
 * @method static bool isUnknown(int|string $value = null)
 */
class Holding extends Enum
{
    protected static function values(): array
    {
        return [
            'companyShare' => 'Company Share',
            'crownLandAdministrator' => 'Crown Land Administrator',
            'executorOfTheWill' => 'Executor of the Will',
            'jointTenants' => 'Joint Tenants',
            'jointTenantsInterSe' => 'Joint Tenants Inter Se',
            'other' => 'Other',
            'pastoralLease' => 'Pastoral Lease',
            'sole' => 'Sole',
            'tennantCommonInEqualShares' => 'Tennant Common in Equal Shares',
            'tennantCommonInSharesOf' => 'Tennant Common in Shares of',
            'timeShare' => 'Time Share',
            'trustee' => 'Trustee',
            'unknown' => 'Unknown',
        ];
    }
}
