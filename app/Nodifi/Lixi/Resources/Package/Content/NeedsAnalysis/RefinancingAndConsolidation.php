<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RefinancingAndConsolidation\RefinancingReason;

class RefinancingAndConsolidation extends LixiDataTransferObject
{
    public ?string $detailsOfCreditCardPlan;

    public ?YesNo $explainedIncreaseInterestRisk;

    public ?YesNo $explainedIncreaseLoanTermRisk;

    public ?YesNo $planToCloseOrReduceCreditCard;

    public ?RefinancingReason $refinancingReason;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'explainedIncreaseInterestRisk' => YesNo::tryFrom(data_get($parameters, 'explainedIncreaseInterestRisk')),
            'explainedIncreaseLoanTermRisk' => YesNo::tryFrom(data_get($parameters, 'explainedIncreaseLoanTermRisk')),
            'planToCloseOrReduceCreditCard' => YesNo::tryFrom(data_get($parameters, 'planToCloseOrReduceCreditCard')),
        ]));
    }
}
