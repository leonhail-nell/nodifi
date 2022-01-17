<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use App\Nodifi\SimpleKyc\Resources\Response\GetApplication\Data;
use Spatie\DataTransferObject\DataTransferObject;

class GetApplicationResponse extends DataTransferObject
{
    public bool $response;

    public Data $data;

    public string $status;
}
