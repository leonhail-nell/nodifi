<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults;

use App\Nodifi\Lixi\Enum\FrequencyShort;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class TotalSystemCalculatedLivingExpenses extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $amount;

    public ?FrequencyShort $frequency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'frequency' => FrequencyShort::tryFrom(data_get($parameters, 'frequency')),
        ]));
    }
}
