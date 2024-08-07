<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\History;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\StatusNameApplicationInstructions;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class Status extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?CarbonInterface $dateTime;

    public ?string $initiatedByName;

    public ?StatusNameApplicationInstructions $name;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'dateTime' => $this->parseDate(data_get($parameters, 'dateTime')),
            'name' => StatusNameApplicationInstructions::tryFrom(data_get($parameters, 'name')),
        ]));
    }
}
