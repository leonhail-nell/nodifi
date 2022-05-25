<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use DateTimeImmutable;
use Carbon\CarbonImmutable;

class Diversification extends LixiDataTransferObject
{
    use ParsesDates;

    public ?string $details;

    public ?CarbonImmutable $diversifiedDate;

    public ?YesNo $isDiversified;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'diversifiedDate' => $this->parseDate(data_get($parameters, 'diversifiedDate')),
            'isDiversified' => YesNo::tryFrom(data_get($parameters, 'isDiversified')),
        ]));
    }
}
