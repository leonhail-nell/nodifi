<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AuState;

class DealingNumber extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?AuState $australianState;

    public ?string $bookNumber;

    public ?string $registeredNumber;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'australianState' => AuState::tryFrom(data_get($parameters, 'australianState')),
        ]));
    }
}
