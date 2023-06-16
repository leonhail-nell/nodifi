<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self equityPlusInsurance()
 * @method static self comprehensiveInsurance()
 * @method static self loanProtection()
 * @method static self marineWarranty()
 * @method static self completeCarCareCover()
 * @method static self fireAndTheft()
 * @method static self totalAssist()
 * @method static self consumerCreditInsurance()
 * @method static self tyre()
 * @method static self purchasePriceProtection()
 * @method static self cashBenefit()
 * @method static self thirdPartyFireAndTheft()
 * @method static self gapEquityInsurance()
 * @method static self thirdParty()
 * @method static self extendedWarranty()
 * @method static self loanTerminationInsurance()
 * @method static self walkawayInsurance()
 * @method static bool isEquityPlusInsurance(int|string $value = null)
 * @method static bool isComprehensiveInsurance(int|string $value = null)
 * @method static bool isLoanProtection(int|string $value = null)
 * @method static bool isMarineWarranty(int|string $value = null)
 * @method static bool isCompleteCarCareCover(int|string $value = null)
 * @method static bool isFireAndTheft(int|string $value = null)
 * @method static bool isTotalAssist(int|string $value = null)
 * @method static bool isConsumerCreditInsurance(int|string $value = null)
 * @method static bool isTyre(int|string $value = null)
 * @method static bool isPurchasePriceProtection(int|string $value = null)
 * @method static bool isCashBenefit(int|string $value = null)
 * @method static bool isThirdPartyFireAndTheft(int|string $value = null)
 * @method static bool isGapequityInsurance(int|string $value = null)
 * @method static bool isThirdParty(int|string $value = null)
 * @method static bool isExtendedWarranty(int|string $value = null)
 * @method static bool isLoanTerminationInsurance(int|string $value = null)
 * @method static bool isWalkawayInsurance(int|string $value = null)
 */
class InsuranceType extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return static::values();
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'equityPlusInsurance' => 'Equity Plus Insurance',
            'comprehensiveInsurance' => 'Comprehensive Insurance',
            'loanProtection' => 'Loan Protection',
            'marineWarranty' => 'Marine Warranty',
            'completeCarCareCover' => 'Complete Car Care Cover',
            'fireAndTheft' => 'Fire And Theft',
            'totalAssist' => 'Total Assist',
            'consumerCreditInsurance' => 'Consumer Credit Insurance',
            'tyre' => 'Tyre',
            'purchasePriceProtection' => 'Purchase Price Protection',
            'cashBenefit' => 'Cash Benefit',
            'thirdPartyFireAndTheft' => 'Third Party Fire And Theft',
            'gapEquityInsurance' => 'GAP/Equity Insurance',
            'thirdParty' => 'Third Party',
            'extendedWarranty' => 'Extended Warranty',
            'loanTerminationInsurance' => 'Loan Termination Insurance',
            'walkawayInsurance' => 'Walkaway Insurance',
        ];
    }
}
