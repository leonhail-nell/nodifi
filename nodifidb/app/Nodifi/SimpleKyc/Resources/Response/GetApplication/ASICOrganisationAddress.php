<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use DateTime;
use Spatie\DataTransferObject\DataTransferObject;

class ASICOrganisationAddress extends DataTransferObject
{
    use ParsesDates;

    public string $AddressType;

    public string $UnformattedAddress;

    public string $City;

    public string $State;

    public string $Postcode;

    public DateTime $StartDate;

    public function __construct(array $parameters)
    {
        $parameters['StartDate'] = $this->parseDate(data_get($parameters, 'StartDate'));

        parent::__construct($parameters);
    }
}
