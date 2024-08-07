<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class StatementOfPosition extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\StatementOfPosition\Applicant[]|null */
    public ?array $applicant;

    public ?CarbonInterface $date;

    public ?YesNo $isSigned;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'date' => $this->parseDate(data_get($parameters, 'date')),
            'isSigned' => YesNo::tryFrom(data_get($parameters, 'isSigned')),
        ]));
    }
}
