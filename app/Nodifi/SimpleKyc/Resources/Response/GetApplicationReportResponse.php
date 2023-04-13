<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationReport\Data;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class GetApplicationReportResponse extends FlexibleDataTransferObject
{
    public bool $response;

    public string $message;

    public string $applicationId;

    public string $responseCode;

    public Data $data;
}
