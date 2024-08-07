<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions\Update;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\EventNameApplicationInstructions;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Event extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?CarbonInterface $dateTime;

    public ?string $details;

    public ?EventNameApplicationInstructions $name;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'dateTime' => $this->parseDate(data_get($parameters, 'dateTime')),
            'name' => EventNameApplicationInstructions::tryFrom(data_get($parameters, 'name')),
        ]));
    }
}
