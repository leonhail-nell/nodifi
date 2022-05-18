<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\InterestRateTypeDetails\FixedRate;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Reason extends FlexibleDataTransferObject
{
    public ?YesNo $avoidingRateIncreaseRisk;

    public ?string $description;

    public ?YesNo $makeBudgetingEasier;

    public ?YesNo $other;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'avoidingRateIncreaseRisk' => YesNo::tryFrom(data_get($parameters, 'avoidingRateIncreaseRisk')),
            'makeBudgetingEasier' => YesNo::tryFrom(data_get($parameters, 'makeBudgetingEasier')),
            'other' => YesNo::tryFrom(data_get($parameters, 'other')),
        ]));
    }
}
