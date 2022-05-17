<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\AuDialingCode;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Phone extends FlexibleDataTransferObject
{
    public ?AuDialingCode $australianDialingCode;

    public ?string $countryCode;

    public ?string $number;

    public ?string $overseasDialingCode;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'australianDialingCode' => AuDialingCode::tryFrom(data_get($parameters, 'australianDialingCode')),
        ]));
    }
}
