<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Address\NonStandard;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Address\POBox;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Address\Standard;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Address extends FlexibleDataTransferObject
{
    public string $uniqueID;

    public string $type;

    public string $suburb;

    public string $australianState;

    public string $australianPostCode;

    public string $country;

    public ?Standard $standard;

    public ?NonStandard $nonStandard;

    public ?POBox $POBox;
}
