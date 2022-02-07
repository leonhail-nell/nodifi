<?php

namespace App\Nodifi\SimpleKyc\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Report extends FlexibleDataTransferObject
{
    public string $name;

    public string $hash;

    public string $documentType;

    public string $url;
}
