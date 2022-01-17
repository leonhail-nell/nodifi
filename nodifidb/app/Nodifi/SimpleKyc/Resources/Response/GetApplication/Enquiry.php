<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use DateTime;
use Spatie\DataTransferObject\DataTransferObject;

class Enquiry extends DataTransferObject
{
    use ParsesDates;

    public DateTime $Date;

    public string $Name;

    public function __construct(array $parameters)
    {
        $parameters['Date'] = $this->parseDate(data_get($parameters, 'Date'));

        parent::__construct($parameters);
    }
}
