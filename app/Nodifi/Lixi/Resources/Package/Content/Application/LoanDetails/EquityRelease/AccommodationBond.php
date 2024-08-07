<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\EquityRelease;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class AccommodationBond extends LixiDataTransferObject
{
    use ParsesDates;

    public ?CarbonInterface $expectedAdmissionDate;

    public ?string $serviceProviderName;

    public ?string $serviceProviderNumber;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'expectedAdmissionDate' => $this->parseDate(data_get($parameters, 'expectedAdmissionDate')),
        ]));
    }
}
