<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\InterestInAdvance;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Reason extends FlexibleDataTransferObject
{
    public ?YesNo $discountsOnInterestRate;

    public ?YesNo $forTaxPurposes;

    public ?YesNo $other;

    public ?YesNo $toAssistWithCashFlowAndBudgeting;

    public ?string $description;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'discountsOnInterestRate' => YesNo::tryFrom(data_get($parameters, 'discountsOnInterestRate')),
            'forTaxPurposes' => YesNo::tryFrom(data_get($parameters, 'forTaxPurposes')),
            'other' => YesNo::tryFrom(data_get($parameters, 'other')),
            'toAssistWithCashFlowAndBudgeting' => YesNo::tryFrom(data_get($parameters, 'toAssistWithCashFlowAndBudgeting')),
        ]));
    }
}
