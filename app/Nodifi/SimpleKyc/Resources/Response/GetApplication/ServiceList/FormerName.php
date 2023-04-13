<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class FormerName extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $organisationName;

    public CarbonInterface $startDate;

    public CarbonInterface $endDate;

    public function __construct(array $parameters)
    {
        $parameters['startDate'] = $this->parseDate(data_get($parameters, 'startDate'));
        $parameters['endDate'] = $this->parseDate(data_get($parameters, 'endDate'));

        parent::__construct($parameters);
    }
}
