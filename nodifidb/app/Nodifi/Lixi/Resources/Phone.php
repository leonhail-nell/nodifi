<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Phone extends FlexibleDataTransferObject
{
    public ?string $australianDialingCode;

    public ?string $countryCode;

    public ?string $number;

    public ?string $overseasDialingCode;
}
