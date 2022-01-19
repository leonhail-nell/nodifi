<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use DateTime;
use Spatie\DataTransferObject\DataTransferObject;

class TradingNames extends DataTransferObject
{
    use ParsesDates;

    public string $name;

    public ?DateTime $effectiveFrom;

    public ?DateTime $effectiveTo;

    public function __construct(array $parameters)
    {
        $parameters['effectiveFrom'] = $this->parseDate(data_get($parameters, 'effectiveFrom'), 'd M Y');
        $parameters['effectiveTo'] = $this->parseDate(data_get($parameters, 'effectiveTo'), 'd M Y');

        parent::__construct($parameters);
    }
}
