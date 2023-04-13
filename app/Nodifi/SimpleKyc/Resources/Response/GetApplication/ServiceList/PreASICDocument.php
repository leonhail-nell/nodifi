<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\DataTransferObject;

class PreASICDocument extends DataTransferObject
{
    use ParsesDates;

    public string $FormCode;

    public CarbonInterface $DateReceived;

    public function __construct(array $parameters)
    {
        $parameters['DateReceived'] = $this->parseDateArray(data_get($parameters, 'DateReceived'));

        parent::__construct($parameters);
    }
}
