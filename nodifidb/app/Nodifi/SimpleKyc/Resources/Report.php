<?php

namespace App\Nodifi\SimpleKyc\Resources;

use Spatie\DataTransferObject\DataTransferObject;

class Report extends DataTransferObject
{
    public string $name;

    public string $hash;

    public string $documentType;

    public string $url;
}
