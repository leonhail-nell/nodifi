<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self acceptanceFee()
 * @method static self additionalSecurityFee()
 * @method static self annualFee()
 * @method static self applicationFee()
 * @method static self brokerageFee()
 * @method static self cashBenefitInsurance()
 * @method static self constructionProgressInspectionFee()
 * @method static self consumerCreditInsurance()
 * @method static self documentationFee()
 * @method static self earlyRepaymentAdminFee()
 * @method static self establishmentFee()
 * @method static self extendedWarrantyInsurance()
 * @method static self guaranteeAssetProtectionInsurance()
 * @method static self inspectionFee()
 * @method static self landTitlesOfficeFinalSearchFee()
 * @method static self landTitlesOfficeSearchFee()
 * @method static self legalFee()
 * @method static self lMI()
 * @method static self loanFee()
 * @method static self mortgageRegistration()
 * @method static self motorVehicleInsurance()
 * @method static self other()
 * @method static self packageFee()
 * @method static self pPSRFee()
 * @method static self rateLockFee()
 * @method static self re-documentationFee()
 * @method static self reducedEquityFee()
 * @method static self riskFee()
 * @method static self rolloverFee()
 * @method static self securityGuaranteeFee()
 * @method static self securityReleaseFee()
 * @method static self servicePlan()
 * @method static self settlementFee()
 * @method static self stampDutyonMortgage()
 * @method static self stampDutyonTransferofProperty()
 * @method static self substituteSecurityFee()
 * @method static self switchFee()
 * @method static self thirdPartyDocumentProductionFee()
 * @method static self titleTransferFee()
 * @method static self tyreandRimInsurance()
 * @method static self unusedFacilityFee()
 * @method static self valuationFee()
 * @method static self withdrawalofCaveatFee()
 * @method static self withdrawalofWritFee()
 *
 * @method static self isAcceptanceFee(int|string $value = null)
 * @method static self isAdditionalSecurityFee(int|string $value = null)
 * @method static self isAnnualFee(int|string $value = null)
 * @method static self isApplicationFee(int|string $value = null)
 * @method static self isBrokerageFee(int|string $value = null)
 * @method static self isCashBenefitInsurance(int|string $value = null)
 * @method static self isConstructionProgressInspectionFee(int|string $value = null)
 * @method static self isConsumerCreditInsurance(int|string $value = null)
 * @method static self isDocumentationFee(int|string $value = null)
 * @method static self isEarlyRepaymentAdminFee(int|string $value = null)
 * @method static self isEstablishmentFee(int|string $value = null)
 * @method static self isExtendedWarrantyInsurance(int|string $value = null)
 * @method static self isGuaranteeAssetProtectionInsurance(int|string $value = null)
 * @method static self isInspectionFee(int|string $value = null)
 * @method static self isLandTitlesOfficeFinalSearchFee(int|string $value = null)
 * @method static self isLandTitlesOfficeSearchFee(int|string $value = null)
 * @method static self isLegalFee(int|string $value = null)
 * @method static self isLMI(int|string $value = null)
 * @method static self isLoanFee(int|string $value = null)
 * @method static self isMortgageRegistration(int|string $value = null)
 * @method static self isMotorVehicleInsurance(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isPackageFee(int|string $value = null)
 * @method static self isPPSRFee(int|string $value = null)
 * @method static self isRateLockFee(int|string $value = null)
 * @method static self isRe-documentationFee(int|string $value = null)
 * @method static self isReducedEquityFee(int|string $value = null)
 * @method static self isRiskFee(int|string $value = null)
 * @method static self isRolloverFee(int|string $value = null)
 * @method static self isSecurityGuaranteeFee(int|string $value = null)
 * @method static self isSecurityReleaseFee(int|string $value = null)
 * @method static self isServicePlan(int|string $value = null)
 * @method static self isSettlementFee(int|string $value = null)
 * @method static self isStampDutyonMortgage(int|string $value = null)
 * @method static self isStampDutyonTransferofProperty(int|string $value = null)
 * @method static self isSubstituteSecurityFee(int|string $value = null)
 * @method static self isSwitchFee(int|string $value = null)
 * @method static self isThirdPartyDocumentProductionFee(int|string $value = null)
 * @method static self isTitleTransferFee(int|string $value = null)
 * @method static self isTyreandRimInsurance(int|string $value = null)
 * @method static self isUnusedFacilityFee(int|string $value = null)
 * @method static self isValuationFee(int|string $value = null)
 * @method static self isWithdrawalofCaveatFee(int|string $value = null)
 * @method static self isWithdrawalofWritFee(int|string $value = null)
 */
class FeeType extends Enum
{
    protected static function values(): array
    {
        return [
            'acceptanceFee' => 'Acceptance Fee',
            'additionalSecurityFee' => 'Additional Security Fee',
            'annualFee' => 'Annual Fee',
            'applicationFee' => 'Application Fee',
            'brokerageFee' => 'Brokerage Fee',
            'cashBenefitInsurance' => 'Cash Benefit Insurance',
            'constructionProgressInspectionFee' => 'Construction Progress Inspection Fee',
            'consumerCreditInsurance' => 'Consumer Credit Insurance',
            'documentationFee' => 'Documentation Fee',
            'earlyRepaymentAdminFee' => 'Early Repayment Admin Fee',
            'establishmentFee' => 'Establishment Fee',
            'extendedWarrantyInsurance' => 'Extended Warranty Insurance',
            'guaranteeAssetProtectionInsurance' => 'Guarantee Asset Protection Insurance',
            'inspectionFee' => 'Inspection Fee',
            'landTitlesOfficeFinalSearchFee' => 'Land Titles Office Final Search Fee',
            'landTitlesOfficeSearchFee' => 'Land Titles Office Search Fee',
            'legalFee' => 'Legal Fee',
            'lMI' => 'LMI',
            'loanFee' => 'Loan Fee',
            'mortgageRegistration' => 'Mortgage Registration',
            'motorVehicleInsurance' => 'Motor Vehicle Insurance',
            'other' => 'Other',
            'packageFee' => 'Package Fee',
            'pPSRFee' => 'PPSR Fee',
            'rateLockFee' => 'Rate Lock Fee',
            're-documentationFee' => 'Re-documentation Fee',
            'reducedEquityFee' => 'Reduced Equity Fee',
            'riskFee' => 'Risk Fee',
            'rolloverFee' => 'Rollover Fee',
            'securityGuaranteeFee' => 'Security Guarantee Fee',
            'securityReleaseFee' => 'Security Release Fee',
            'servicePlan' => 'Service Plan',
            'settlementFee' => 'Settlement Fee',
            'stampDutyonMortgage' => 'Stamp Duty on Mortgage',
            'stampDutyonTransferofProperty' => 'Stamp Duty on Transfer of Property',
            'substituteSecurityFee' => 'Substitute Security Fee',
            'switchFee' => 'Switch Fee',
            'thirdPartyDocumentProductionFee' => 'Third Party Document Production Fee',
            'titleTransferFee' => 'Title Transfer Fee',
            'tyreandRimInsurance' => 'Tyre and Rim Insurance',
            'unusedFacilityFee' => 'Unused Facility Fee',
            'valuationFee' => 'Valuation Fee',
            'withdrawalofCaveatFee' => 'Withdrawal of Caveat Fee',
            'withdrawalofWritFee' => 'Withdrawal of Writ Fee',
        ];
    }
}
