<?php

namespace App\Nodifi\Lixi\Resources\Package\Instructions\AccountCreationInstructions\Update;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\EventNameAccountCreationInstructions;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Event extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?DateTimeImmutable $dateTime;

    public ?string $details;

    public ?EventNameAccountCreationInstructions $name;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'dateTime' => $this->parseDate(data_get($parameters, 'dateTime')),
            'name' => EventNameAccountCreationInstructions::tryFrom(data_get($parameters, 'name')),
        ]));
    }
}
