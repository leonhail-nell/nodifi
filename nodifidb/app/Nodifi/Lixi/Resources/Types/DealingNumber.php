<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AuState;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DealingNumber extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?AuState $australianState;

    public ?string $bookNumber;

    public ?string $registeredNumber;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'australianState' => AuState::tryFrom(data_get($parameters, 'australianState')),
        ]));
    }
}
