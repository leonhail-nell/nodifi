<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\Data;
use Spatie\DataTransferObject\DataTransferObject;

class GetApplicationDataResponse extends DataTransferObject
{
    public bool $response;

    public string $message;

    public string $applicationId;

    public string $responseCode;

    public Data $data;
}
