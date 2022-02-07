<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\Data;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class GetApplicationDataResponse extends FlexibleDataTransferObject
{
    public bool $response;

    public string $message;

    public string $applicationId;

    public string $responseCode;

    public Data $data;
}
