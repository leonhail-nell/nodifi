<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\InterestInAdvance;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Reason extends LixiDataTransferObject
{
    public ?string $description;

    public ?YesNo $discountsOnInterestRate;

    public ?YesNo $forTaxPurposes;

    public ?YesNo $other;

    public ?YesNo $toAssistWithCashFlowAndBudgeting;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'discountsOnInterestRate' => YesNo::tryFrom(data_get($parameters, 'discountsOnInterestRate')),
            'forTaxPurposes' => YesNo::tryFrom(data_get($parameters, 'forTaxPurposes')),
            'other' => YesNo::tryFrom(data_get($parameters, 'other')),
            'toAssistWithCashFlowAndBudgeting' => YesNo::tryFrom(data_get($parameters, 'toAssistWithCashFlowAndBudgeting')),
        ]));
    }
}
