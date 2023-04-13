<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\DataTransferObject;

class AbnStatus extends DataTransferObject
{
    use ParsesDates;

    public string $value;

    public ?CarbonInterface $from;

    public ?CarbonInterface $to;

    public function __construct(array $parameters)
    {
        $parameters['from'] = $this->parseDate(data_get($parameters, 'from'), 'd M Y');
        $parameters['to'] = $this->parseDate(data_get($parameters, 'to'), 'd M Y');

        parent::__construct($parameters);
    }
}
