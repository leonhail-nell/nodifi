<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults;

use App\Nodifi\Lixi\Enum\FrequencyShort;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class TotalSystemCalculatedLivingExpenses extends FlexibleDataTransferObject
{
    public ?FrequencyShort $frequency;

    public ?float $amount;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'frequency' => FrequencyShort::tryFrom(data_get($parameters, 'frequency')),
        ]));
    }
}
