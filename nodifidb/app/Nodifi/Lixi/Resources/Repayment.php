<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Repayment extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $dayOfMonth;

    public ?FrequencyFull $frequency;

    public ?int $frequentyInterval;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'frequency' => FrequencyFull::tryFrom(data_get($parameters, 'frequency')),
        ]));
    }
}
