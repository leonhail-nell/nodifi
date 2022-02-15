<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use App\Nodifi\SimpleKyc\Concerns\NormaliseArray;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class IssuedCapitalDetails extends FlexibleDataTransferObject
{
    use NormaliseArray;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\IssuedCapitalItem[] */
    public array $IssuedCapitalItem;

    public function __construct(array $parameters)
    {
        $parameters['IssuedCapitalItem'] = $this->normaliseArray(data_get($parameters, 'IssuedCapitalItem', []), 'ClassCode');

        parent::__construct($parameters);
    }
}
