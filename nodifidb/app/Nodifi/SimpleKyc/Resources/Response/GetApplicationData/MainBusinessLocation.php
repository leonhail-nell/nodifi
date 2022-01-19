<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use DateTime;
use Spatie\DataTransferObject\DataTransferObject;

class MainBusinessLocation extends DataTransferObject
{
    use ParsesDates;

    public string $value;

    public ?DateTime $from;

    public ?DateTime $to;

    public function __construct(array $parameters)
    {
        $parameters['from'] = $this->parseDate(data_get($parameters, 'from'), 'd M Y');
        $parameters['to'] = $this->parseDate(data_get($parameters, 'to'), 'd M Y');

        parent::__construct($parameters);
    }
}
