<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\Resources\Package\Publisher\Software;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Publisher extends FlexibleDataTransferObject
{
    public string $LIXICode;

    public ?string $companyName;

    public ?string $publishedDateTime;

    public ?Software $software;
}
