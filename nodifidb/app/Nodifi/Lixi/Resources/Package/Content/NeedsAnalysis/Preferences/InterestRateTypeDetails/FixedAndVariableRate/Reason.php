<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\InterestRateTypeDetails\FixedAndVariableRate;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Reason extends FlexibleDataTransferObject
{
    public ?string $description;

    public ?YesNo $flexibility;

    public ?YesNo $limitingRateIncreaseRisk;

    public ?YesNo $makeBudgetingEasier;

    public ?YesNo $other;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'flexibility' => YesNo::tryFrom(data_get($parameters, 'flexibility')),
            'limitingRateIncreaseRisk' => YesNo::tryFrom(data_get($parameters, 'limitingRateIncreaseRisk')),
            'makeBudgetingEasier' => YesNo::tryFrom(data_get($parameters, 'makeBudgetingEasier')),
            'other' => YesNo::tryFrom(data_get($parameters, 'other')),
        ]));
    }
}
