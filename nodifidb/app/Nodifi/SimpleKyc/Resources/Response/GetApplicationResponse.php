<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use App\Nodifi\SimpleKyc\Resources\Response\GetApplication\Data;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class GetApplicationResponse extends FlexibleDataTransferObject
{
    public bool $response;

    public Data $data;

    public string $status;
}
