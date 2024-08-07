<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self acceptanceFee()
 * @method static self additionalSecurityFee()
 * @method static self administrativeFee()
 * @method static self annualFee()
 * @method static self applicationFee()
 * @method static self brokerageFee()
 * @method static self cancelledChequeFee()
 * @method static self cashBenefitInsurance()
 * @method static self constructionProgressInspectionFee()
 * @method static self consumerCreditInsurance()
 * @method static self deferredEstablishmentFee()
 * @method static self documentationFee()
 * @method static self earlyRepaymentAdminFee()
 * @method static self earlyTerminationAdjustmentFee()
 * @method static self establishmentFee()
 * @method static self excessChequeFee()
 * @method static self extendedWarrantyInsurance()
 * @method static self guaranteeAssetProtectionInsurance()
 * @method static self inspectionFee()
 * @method static self LMI()
 * @method static self landTitlesOfficeFinalSearchFee()
 * @method static self landTitlesOfficeSearchFee()
 * @method static self legalFee()
 * @method static self lineFee()
 * @method static self loanFee()
 * @method static self mortgageRegistration()
 * @method static self motorVehicleInsurance()
 * @method static self other()
 * @method static self PPSRFee()
 * @method static self packageFee()
 * @method static self rateLockFee()
 * @method static self redocumentationFee()
 * @method static self reducedEquityFee()
 * @method static self riskFee()
 * @method static self rolloverFee()
 * @method static self securityGuaranteeFee()
 * @method static self securityReleaseFee()
 * @method static self servicePlan()
 * @method static self settlementFee()
 * @method static self stampDutyOnMortgage()
 * @method static self stampDutyOnMortgageDischarge()
 * @method static self stampDutyOnTransferOfProperty()
 * @method static self substituteSecurityFee()
 * @method static self switchFee()
 * @method static self thirdPartyDocumentProductionFee()
 * @method static self titleTransferFee()
 * @method static self topUpEstablishmentFee()
 * @method static self tyreAndRimInsurance()
 * @method static self unusedFacilityFee()
 * @method static self valuationFee()
 * @method static self withdrawalOfCaveatFee()
 * @method static self withdrawalOfWritFee()
 * @method static bool isAcceptanceFee(int|string $value = null)
 * @method static bool isAdditionalSecurityFee(int|string $value = null)
 * @method static bool isAdministrativeFee(int|string $value = null)
 * @method static bool isAnnualFee(int|string $value = null)
 * @method static bool isApplicationFee(int|string $value = null)
 * @method static bool isBrokerageFee(int|string $value = null)
 * @method static bool isCancelledChequeFee(int|string $value = null)
 * @method static bool isCashBenefitInsurance(int|string $value = null)
 * @method static bool isConstructionProgressInspectionFee(int|string $value = null)
 * @method static bool isConsumerCreditInsurance(int|string $value = null)
 * @method static bool isDeferredEstablishmentFee(int|string $value = null)
 * @method static bool isDocumentationFee(int|string $value = null)
 * @method static bool isEarlyRepaymentAdminFee(int|string $value = null)
 * @method static bool isEarlyTerminationAdjustmentFee(int|string $value = null)
 * @method static bool isEstablishmentFee(int|string $value = null)
 * @method static bool isExcessChequeFee(int|string $value = null)
 * @method static bool isExtendedWarrantyInsurance(int|string $value = null)
 * @method static bool isGuaranteeAssetProtectionInsurance(int|string $value = null)
 * @method static bool isInspectionFee(int|string $value = null)
 * @method static bool isLMI(int|string $value = null)
 * @method static bool isLandTitlesOfficeFinalSearchFee(int|string $value = null)
 * @method static bool isLandTitlesOfficeSearchFee(int|string $value = null)
 * @method static bool isLegalFee(int|string $value = null)
 * @method static bool isLineFee(int|string $value = null)
 * @method static bool isLoanFee(int|string $value = null)
 * @method static bool isMortgageRegistration(int|string $value = null)
 * @method static bool isMotorVehicleInsurance(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPPSRFee(int|string $value = null)
 * @method static bool isPackageFee(int|string $value = null)
 * @method static bool isRateLockFee(int|string $value = null)
 * @method static bool isRedocumentationFee(int|string $value = null)
 * @method static bool isReducedEquityFee(int|string $value = null)
 * @method static bool isRiskFee(int|string $value = null)
 * @method static bool isRolloverFee(int|string $value = null)
 * @method static bool isSecurityGuaranteeFee(int|string $value = null)
 * @method static bool isSecurityReleaseFee(int|string $value = null)
 * @method static bool isServicePlan(int|string $value = null)
 * @method static bool isSettlementFee(int|string $value = null)
 * @method static bool isStampDutyOnMortgage(int|string $value = null)
 * @method static bool isStampDutyOnMortgageDischarge(int|string $value = null)
 * @method static bool isStampDutyOnTransferOfProperty(int|string $value = null)
 * @method static bool isSubstituteSecurityFee(int|string $value = null)
 * @method static bool isSwitchFee(int|string $value = null)
 * @method static bool isThirdPartyDocumentProductionFee(int|string $value = null)
 * @method static bool isTitleTransferFee(int|string $value = null)
 * @method static bool isTopUpEstablishmentFee(int|string $value = null)
 * @method static bool isTyreAndRimInsurance(int|string $value = null)
 * @method static bool isUnusedFacilityFee(int|string $value = null)
 * @method static bool isValuationFee(int|string $value = null)
 * @method static bool isWithdrawalOfCaveatFee(int|string $value = null)
 * @method static bool isWithdrawalOfWritFee(int|string $value = null)
 */
class FeeType extends Enum
{
    protected static function values(): array
    {
        return [
            'acceptanceFee' => 'Acceptance Fee',
            'additionalSecurityFee' => 'Additional Security Fee',
            'administrativeFee' => 'Administrative Fee',
            'annualFee' => 'Annual Fee',
            'applicationFee' => 'Application Fee',
            'brokerageFee' => 'Brokerage Fee',
            'cancelledChequeFee' => 'Cancelled Cheque Fee',
            'cashBenefitInsurance' => 'Cash Benefit Insurance',
            'constructionProgressInspectionFee' => 'Construction Progress Inspection Fee',
            'consumerCreditInsurance' => 'Consumer Credit Insurance',
            'deferredEstablishmentFee' => 'Deferred Establishment Fee',
            'documentationFee' => 'Documentation Fee',
            'earlyRepaymentAdminFee' => 'Early Repayment Admin Fee',
            'earlyTerminationAdjustmentFee' => 'Early Termination Adjustment Fee',
            'establishmentFee' => 'Establishment Fee',
            'excessChequeFee' => 'Excess Cheque Fee',
            'extendedWarrantyInsurance' => 'Extended Warranty Insurance',
            'guaranteeAssetProtectionInsurance' => 'Guarantee Asset Protection Insurance',
            'inspectionFee' => 'Inspection Fee',
            'landTitlesOfficeFinalSearchFee' => 'Land Titles Office Final Search Fee',
            'landTitlesOfficeSearchFee' => 'Land Titles Office Search Fee',
            'legalFee' => 'Legal Fee',
            'lineFee' => 'Line Fee',
            'loanFee' => 'Loan Fee',
            'mortgageRegistration' => 'Mortgage Registration',
            'motorVehicleInsurance' => 'Motor Vehicle Insurance',
            'other' => 'Other',
            'PPSRFee' => 'PPSR Fee',
            'packageFee' => 'Package Fee',
            'rateLockFee' => 'Rate Lock Fee',
            'reDocumentationFee' => 'Re-documentation Fee',
            'reducedEquityFee' => 'Reduced Equity Fee',
            'riskFee' => 'Risk Fee',
            'rolloverFee' => 'Rollover Fee',
            'securityGuaranteeFee' => 'Security Guarantee Fee',
            'securityReleaseFee' => 'Security Release Fee',
            'servicePlan' => 'Service Plan',
            'settlementFee' => 'Settlement Fee',
            'stampDutyOnMortgage' => 'Stamp Duty on Mortgage',
            'stampDutyOnMortgageDischarge' => 'Stamp Duty on Mortgage Discharge',
            'stampDutyOnTransferOfProperty' => 'Stamp Duty on Transfer of Property',
            'substituteSecurityFee' => 'Substitute Security Fee',
            'switchFee' => 'Switch Fee',
            'thirdPartyDocumentProductionFee' => 'Third Party Document Production Fee',
            'titleTransferFee' => 'Title Transfer Fee',
            'topUpEstablishmentFee' => 'Top Up Establishment Fee',
            'tyreAndRimInsurance' => 'Tyre and Rim Insurance',
            'unusedFacilityFee' => 'Unused Facility Fee',
            'valuationFee' => 'Valuation Fee',
            'withdrawalOfCaveatFee' => 'Withdrawal of Caveat Fee',
            'withdrawalOfWritFee' => 'Withdrawal of Writ Fee',
        ];
    }
}
