<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Enquiry extends FlexibleDataTransferObject
{
    use ParsesDates;

    public CarbonInterface $Date;

    public string $Name;

    public function __construct(array $parameters)
    {
        $parameters['Date'] = $this->parseDate(data_get($parameters, 'Date'));

        parent::__construct($parameters);
    }
}
