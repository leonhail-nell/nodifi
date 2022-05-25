<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\AuDialingCode;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Phone extends LixiDataTransferObject
{
    public ?AuDialingCode $australianDialingCode;

    public ?string $countryCode;

    public ?string $number;

    public ?string $overseasDialingCode;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'australianDialingCode' => AuDialingCode::tryFrom(data_get($parameters, 'australianDialingCode')),
        ]));
    }
}
