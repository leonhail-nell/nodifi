<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults;

use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\LixiDataTransferObject;

class TotalBorrowingExpenses extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $amount;

    public ?FrequencyFull $frequency;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'frequency' => FrequencyFull::tryFrom(data_get($parameters, 'frequency')),
        ]));
    }
}
