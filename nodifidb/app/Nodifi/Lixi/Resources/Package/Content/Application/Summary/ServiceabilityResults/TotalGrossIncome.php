<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults;

use App\Nodifi\Lixi\Enum\FrequencyShortList;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class TotalGrossIncome extends FlexibleDataTransferObject
{
    public ?float $amount;

    public ?FrequencyShortList $frequency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'frequency' => FrequencyShortList::tryFrom(data_get($parameters, 'frequency')),
        ]));
    }
}
