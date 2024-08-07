<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AuState;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class DealingNumber extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?AuState $australianState;

    public ?string $bookNumber;

    public ?CarbonInterface $date;

    public ?string $registeredNumber;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'australianState' => AuState::tryFrom(data_get($parameters, 'australianState')),
            'date' => $this->parseDate(data_get($parameters, 'date')),
        ]));
    }
}
