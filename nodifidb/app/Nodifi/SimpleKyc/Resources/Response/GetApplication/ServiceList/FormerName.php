<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\Carbon;
use Spatie\DataTransferObject\DataTransferObject;

class FormerName extends DataTransferObject
{
    use ParsesDates;

    public string $organisationName;

    public Carbon $startDate;

    public Carbon $endDate;

    public function __construct(array $parameters)
    {
        $parameters['startDate'] = $this->parseDate(data_get($parameters, 'startDate'));
        $parameters['endDate'] = $this->parseDate(data_get($parameters, 'endDate'));

        parent::__construct($parameters);
    }
}
