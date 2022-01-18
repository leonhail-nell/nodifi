<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class Gst extends DataTransferObject
{
    public string $value;

    public string $from;

    public string $to;
}
