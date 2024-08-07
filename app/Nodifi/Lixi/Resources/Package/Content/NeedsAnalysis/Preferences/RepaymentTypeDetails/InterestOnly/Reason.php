<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\InterestOnly;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Reason extends LixiDataTransferObject
{
    public ?YesNo $accommodateAnticipatedNonRecurringExpenseItem;

    public ?YesNo $accommodateTemporaryReductionInIncome;

    public ?YesNo $createFundsForInvestmentPurposes;

    public ?string $description;

    public ?YesNo $maximiseCashFlow;

    public ?YesNo $minimiseCashFlowImpactDuringConstruction;

    public ?YesNo $minimiseCashFlowImpactDuringTheBridgingPeriod;

    public ?YesNo $other;

    public ?YesNo $planToConvertToInvestmentProperty;

    public ?YesNo $principalReductionsInAnOffsetFacility;

    public ?YesNo $recommendation;

    public ?YesNo $taxationOrAccountingReasons;

    public ?YesNo $variableAndUnpredictableIncome;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'accommodateAnticipatedNonRecurringExpenseItem' => YesNo::tryFrom(data_get($parameters, 'accommodateAnticipatedNonRecurringExpenseItem')),
            'accommodateTemporaryReductionInIncome' => YesNo::tryFrom(data_get($parameters, 'accommodateTemporaryReductionInIncome')),
            'createFundsForInvestmentPurposes' => YesNo::tryFrom(data_get($parameters, 'createFundsForInvestmentPurposes')),
            'maximiseCashFlow' => YesNo::tryFrom(data_get($parameters, 'maximiseCashFlow')),
            'minimiseCashFlowImpactDuringConstruction' => YesNo::tryFrom(data_get($parameters, 'minimiseCashFlowImpactDuringConstruction')),
            'minimiseCashFlowImpactDuringTheBridgingPeriod' => YesNo::tryFrom(data_get($parameters, 'minimiseCashFlowImpactDuringTheBridgingPeriod')),
            'other' => YesNo::tryFrom(data_get($parameters, 'other')),
            'planToConvertToInvestmentProperty' => YesNo::tryFrom(data_get($parameters, 'planToConvertToInvestmentProperty')),
            'principalReductionsInAnOffsetFacility' => YesNo::tryFrom(data_get($parameters, 'principalReductionsInAnOffsetFacility')),
            'recommendation' => YesNo::tryFrom(data_get($parameters, 'recommendation')),
            'taxationOrAccountingReasons' => YesNo::tryFrom(data_get($parameters, 'taxationOrAccountingReasons')),
            'variableAndUnpredictableIncome' => YesNo::tryFrom(data_get($parameters, 'variableAndUnpredictableIncome')),
        ]));
    }
}
