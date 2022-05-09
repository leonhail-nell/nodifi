<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

abstract class Phone extends FlexibleDataTransferObject
{
    public ?string $countryCode;

    public ?string $overseasDialingCode;

    public ?string $australianDialingCode;

    public string $number;
}
