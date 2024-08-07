<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\History;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\SubmissionType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\History\Submission\Submitter;
use Carbon\CarbonInterface;

class Submission extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?CarbonInterface $dateTime;

    public ?string $IPv4Address;

    public ?string $IPv6Address;

    public ?Submitter $submitter;

    public ?SubmissionType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'dateTime' => $this->parseDate(data_get($parameters, 'dateTime')),
            'type' => SubmissionType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
