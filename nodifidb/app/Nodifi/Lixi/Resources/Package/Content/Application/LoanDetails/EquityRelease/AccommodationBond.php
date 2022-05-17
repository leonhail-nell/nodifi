<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\EquityRelease;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AccommodationBond extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?DateTimeImmutable $expectedAdmissionDate;

    public ?string $serviceProviderName;

    public ?string $serviceProviderNumber;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'expectedAdmissionDate' => $this->parseDate(data_get($parameters, 'expectedAdmissionDate')),
        ]));
    }
}
