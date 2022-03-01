<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use App\Nodifi\SimpleKyc\Concerns\NormaliseArray;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CompanyExtendedDetails extends FlexibleDataTransferObject
{
    use NormaliseArray;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\SICCode[] */
    public array $SICCode;

    public function __construct(array $parameters)
    {
        $parameters['SICCode'] = $this->normaliseArray(data_get($parameters, 'SICCode', []), 'Code');

        parent::__construct($parameters);
    }
}
