<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RefinancingAndConsolidation\RefinancingReason;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RefinancingAndConsolidation extends FlexibleDataTransferObject
{
    public ?string $detailsOfCreditCardPlan;

    public ?YesNo $explainedIncreaseInterestRisk;

    public ?YesNo $explainedIncreaseLoanTermRisk;

    public ?YesNo $planToCloseOrReduceCreditCard;

    public ?RefinancingReason $refinancingReason;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'explainedIncreaseInterestRisk' => YesNo::tryFrom(data_get($parameters, 'explainedIncreaseInterestRisk')),
            'explainedIncreaseLoanTermRisk' => YesNo::tryFrom(data_get($parameters, 'explainedIncreaseLoanTermRisk')),
            'planToCloseOrReduceCreditCard' => YesNo::tryFrom(data_get($parameters, 'planToCloseOrReduceCreditCard')),
        ]));
    }
}
