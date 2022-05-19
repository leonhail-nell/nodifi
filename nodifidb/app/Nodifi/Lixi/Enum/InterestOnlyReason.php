<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self createFundsForInvestmentPurposes()
 * @method static self largeNonrecurringExpenses()
 * @method static self maximiseCashFlow()
 * @method static self minimiseCashFlowImpactDuringConstruction()
 * @method static self minimiseCashFlowImpactDuringTheBridgingPeriod()
 * @method static self otherReason()
 * @method static self planToConvertToInvestmentProperty()
 * @method static self principalReductionsInAnOffsetFacility()
 * @method static self recommendationFromIndependentFinancialAdviser()
 * @method static self taxationFinancialOrAccountingReasons()
 * @method static self temporaryReductionInIncome()
 * @method static self variableIncome()
 *
 * @method static bool isCreateFundsForInvestmentPurposes(int|string $value = null)
 * @method static bool isLargeNonrecurringExpenses(int|string $value = null)
 * @method static bool isMaximiseCashFlow(int|string $value = null)
 * @method static bool isMinimiseCashFlowImpactDuringConstruction(int|string $value = null)
 * @method static bool isMinimiseCashFlowImpactDuringTheBridgingPeriod(int|string $value = null)
 * @method static bool isOtherReason(int|string $value = null)
 * @method static bool isPlanToConvertToInvestmentProperty(int|string $value = null)
 * @method static bool isPrincipalReductionsInAnOffsetFacility(int|string $value = null)
 * @method static bool isRecommendationFromIndependentFinancialAdviser(int|string $value = null)
 * @method static bool isTaxationFinancialOrAccountingReasons(int|string $value = null)
 * @method static bool isTemporaryReductionInIncome(int|string $value = null)
 * @method static bool isVariableIncome(int|string $value = null)
 */
class InterestOnlyReason extends Enum
{
    protected static function values(): array
    {
        return [
            'createFundsForInvestmentPurposes' => 'Create funds for investment purposes',
            'largeNonRecurringExpenses' => 'Large non-recurring expenses',
            'maximiseCashFlow' => 'Maximise cash flow',
            'minimiseCashFlowImpactDuringConstruction' => 'Minimise Cash Flow Impact During Construction',
            'minimiseCashFlowImpactDuringTheBridgingPeriod' => 'Minimise Cash Flow Impact During the Bridging Period',
            'otherReason' => 'Other reason',
            'planToConvertToInvestmentProperty' => 'Plan to convert to investment property',
            'principalReductionsInAnOffsetFacility' => 'Principal reductions in an offset facility',
            'recommendationFromIndependentFinancialAdviser' => 'Recommendation From Independent Financial Adviser',
            'taxationFinancialOrAccountingReasons' => 'Taxation, financial or accounting reasons',
            'temporaryReductionInIncome' => 'Temporary reduction in income',
            'variableIncome' => 'Variable income',
        ];
    }
}
