<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use App\Nodifi\SimpleKyc\Concerns\NormaliseArray;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class IssuedCapitalDetails extends FlexibleDataTransferObject
{
    use NormaliseArray;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\IssuedCapitalItem[] */
    public ?array $IssuedCapitalItem;

    public function __construct(array $parameters)
    {
        $parameters['IssuedCapitalItem'] = $this->normaliseArray(data_get($parameters, 'IssuedCapitalItem', []), 'DocumentNum');

        parent::__construct($parameters);
    }
}
