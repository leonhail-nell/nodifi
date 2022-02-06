<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use App\Nodifi\SimpleKyc\Resources\Response\ASICAddress;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ASICContactAddress extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ASICAddress $Address;

    public CarbonInterface $StartDate;

    public function __construct(array $parameters)
    {
        $parameters['StartDate'] = $this->parseDateArray(data_get($parameters, 'StartDate'));

        parent::__construct($parameters);
    }
}
