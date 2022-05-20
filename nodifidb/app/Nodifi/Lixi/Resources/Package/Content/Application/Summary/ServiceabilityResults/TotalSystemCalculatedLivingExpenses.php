<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Enum\FrequencyShort;

class TotalSystemCalculatedLivingExpenses extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $amount;

    public ?FrequencyShort $frequency;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'frequency' => FrequencyShort::tryFrom(data_get($parameters, 'frequency')),
        ]));
    }
}
