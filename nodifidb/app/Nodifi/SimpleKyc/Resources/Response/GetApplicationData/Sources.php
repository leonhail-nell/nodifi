<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class Sources extends DataTransferObject
{
    public string $source;

    public string $extractDate;

    public string $status;
}
