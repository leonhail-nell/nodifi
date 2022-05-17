<?php

namespace App\Nodifi\Lixi\Resources\Package\Content;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class StatementOfPosition extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?DateTimeImmutable $date;

    public ?YesNo $isSigned;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\StatementOfPosition\Applicant[]|null */
    public ?array $applicant;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'date' => $this->parseDate(data_get($parameters, 'date')),
            'isSigned' => YesNo::tryFrom(data_get($parameters, 'isSigned')),
        ]));
    }
}
