<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self businessOwnership()
 * @method static self businessSourcedIncome()
 * @method static self companySaleOrEarnings()
 * @method static self directorship()
 * @method static self divorceSettlement()
 * @method static self employmentIncome()
 * @method static self family()
 * @method static self gift()
 * @method static self governmentBenefit()
 * @method static self grant()
 * @method static self inheritance()
 * @method static self insuranceSettlementProceeds()
 * @method static self investmentIncome()
 * @method static self loanInterestIncome()
 * @method static self lottery()
 * @method static self other()
 * @method static self ownerFund()
 * @method static self parentalSupport()
 * @method static self payroll()
 * @method static self pension()
 * @method static self personalSavings()
 * @method static self rentalIncome()
 * @method static self royalties()
 * @method static self saleOfAsset()
 * @method static self saleOfRealEstateAsset()
 * @method static self scholarship()
 * @method static self significantOther()
 * @method static self taxRefund()
 * @method static self thirdParty()
 * @method static self topExecutive()
 * @method static self trustFund()
 * @method static bool isBusinessOwnership(int|string $value = null)
 * @method static bool isBusinessSourcedIncome(int|string $value = null)
 * @method static bool isCompanySaleOrEarnings(int|string $value = null)
 * @method static bool isDirectorship(int|string $value = null)
 * @method static bool isDivorceSettlement(int|string $value = null)
 * @method static bool isEmploymentIncome(int|string $value = null)
 * @method static bool isFamily(int|string $value = null)
 * @method static bool isGift(int|string $value = null)
 * @method static bool isGovernmentBenefit(int|string $value = null)
 * @method static bool isGrant(int|string $value = null)
 * @method static bool isInheritance(int|string $value = null)
 * @method static bool isInsuranceSettlementProceeds(int|string $value = null)
 * @method static bool isInvestmentIncome(int|string $value = null)
 * @method static bool isLoanInterestIncome(int|string $value = null)
 * @method static bool isLottery(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isOwnerFund(int|string $value = null)
 * @method static bool isParentalSupport(int|string $value = null)
 * @method static bool isPayroll(int|string $value = null)
 * @method static bool isPension(int|string $value = null)
 * @method static bool isPersonalSavings(int|string $value = null)
 * @method static bool isRentalIncome(int|string $value = null)
 * @method static bool isRoyalties(int|string $value = null)
 * @method static bool isSaleOfAsset(int|string $value = null)
 * @method static bool isSaleOfRealEstateAsset(int|string $value = null)
 * @method static bool isScholarship(int|string $value = null)
 * @method static bool isSignificantOther(int|string $value = null)
 * @method static bool isTaxRefund(int|string $value = null)
 * @method static bool isThirdParty(int|string $value = null)
 * @method static bool isTopExecutive(int|string $value = null)
 * @method static bool isTrustFund(int|string $value = null)
 */
class SourceOfFundsType extends Enum
{
    protected static function values(): array
    {
        return [
            'businessOwnership' => 'Business Ownership',
            'businessSourcedIncome' => 'Business Sourced Income',
            'companySaleOrEarnings' => 'Company Sale or Earnings',
            'directorship' => 'Directorship',
            'divorceSettlement' => 'Divorce Settlement',
            'employmentIncome' => 'Employment Income',
            'family' => 'Family',
            'gift' => 'Gift',
            'governmentBenefit' => 'Government Benefit',
            'grant' => 'Grant',
            'inheritance' => 'Inheritance',
            'insuranceSettlementProceeds' => 'Insurance Settlement Proceeds',
            'investmentIncome' => 'Investment Income',
            'loanInterestIncome' => 'Loan Interest Income',
            'lottery' => 'Lottery',
            'other' => 'Other',
            'ownerFund' => 'Owner Fund',
            'parentalSupport' => 'Parental Support',
            'payroll' => 'Payroll',
            'pension' => 'Pension',
            'personalSavings' => 'Personal Savings',
            'rentalIncome' => 'Rental Income',
            'royalties' => 'Royalties',
            'saleOfAsset' => 'Sale of Asset',
            'saleOfRealEstateAsset' => 'Sale of Real Estate Asset',
            'scholarship' => 'Scholarship',
            'significantOther' => 'Significant Other',
            'taxRefund' => 'Tax Refund',
            'thirdParty' => 'Third Party',
            'topExecutive' => 'Top Executive',
            'trustFund' => 'Trust Fund',
        ];
    }
}
