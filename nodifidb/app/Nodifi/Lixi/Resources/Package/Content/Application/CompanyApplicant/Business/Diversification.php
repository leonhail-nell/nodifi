<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Diversification extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?DateTimeImmutable $diversifiedDate;

    public ?YesNo $isDiversified;

    public ?string $details;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'diversifiedDate' => $this->parseDate(data_get($parameters, 'diversifiedDate')),
            'isDiversified' => YesNo::tryFrom(data_get($parameters, 'isDiversified')),
        ]));
    }
}
