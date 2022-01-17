<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use App\Nodifi\SimpleKyc\Resources\Response\Address;
use DateTime;
use Spatie\DataTransferObject\DataTransferObject;

class ASICContactAddress extends DataTransferObject
{
    use ParsesDates;

    public Address $Address;

    public DateTime $StartDate;

    public function __construct(array $parameters)
    {
        $parameters['StartDate'] = $this->parseDate(data_get($parameters, 'StartDate'));

        parent::__construct($parameters);
    }
}
