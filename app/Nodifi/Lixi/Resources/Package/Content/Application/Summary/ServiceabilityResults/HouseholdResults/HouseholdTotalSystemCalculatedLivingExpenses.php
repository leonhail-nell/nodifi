<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\HouseholdResults;

use App\Nodifi\Lixi\Enum\FrequencyShort;
use App\Nodifi\Lixi\LixiDataTransferObject;

class HouseholdTotalSystemCalculatedLivingExpenses extends LixiDataTransferObject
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
