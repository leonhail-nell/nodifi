<?php

namespace App\Nodifi\Salesforce\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self assetFinance()
 * @method static self novatedLease()
 * @method static self propertyFinance()
 * @method static self businessFunding()
 * @method static self unsecuredPersonalLoan()
 * @method static bool isAssetFinance(int|string $value = null)
 * @method static bool isNovatedLease(int|string $value = null)
 * @method static bool isPropertyFinance(int|string $value = null)
 * @method static bool isBusinessFunding(int|string $value = null)
 * @method static bool isUnsecuredPersonalLoan(int|string $value = null)
 */
class SalesforceLoanType extends Enum
{
    protected static function values(): array
    {
        return [
            'assetFinance' => 'Asset Finance',
            'novatedLease' => 'Novated Lease',
            'propertyFinance' => 'Property Finance',
            'businessFunding' => 'Business Funding',
            'unsecuredPersonalLoan' => 'Unsecured Personal Loan',
        ];
    }
}
