<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\SecurityPriority;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Security extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Security;

    public ?float $allocatedAmount;

    public ?SecurityPriority $priority;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'priority' => SecurityPriority::tryFrom(data_get($parameters, 'priority')),
        ]));
    }
}
