<?php

namespace App\Nodifi\Salesforce\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self consumerAsset()
 * @method static self novatedLease()
 * @method static self commercialAsset()
 * @method static self businessFunding()
 * @method static self consumerPersonalLoan()
 * @method static self commercialBusinessFunding()
 * @method static bool isConsumerAsset(int|string $value = null)
 * @method static bool isNovatedLease(int|string $value = null)
 * @method static bool isCommercialAsset(int|string $value = null)
 * @method static bool isBusinessFunding(int|string $value = null)
 * @method static bool isConsumerPersonalLoan(int|string $value = null)
 * @method static bool isCommercialBusinessFunding(int|string $value = null)
 */
class SalesforceOppLoanType extends Enum
{
    protected static function values(): array
    {
        return [
            'consumerAsset' => 'Consumer - Asset',
            'novatedLease' => 'Novated Lease',
            'commercialAsset' => 'Commercial - Asset',
            'consumerPersonalLoan' => 'Consumer - Personal Loan',
            'commercialBusinessFunding' => 'Commercial - Business Funding',
        ];
    }
}
