<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Kyc\SimpleKyc\ResponseCode;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class GetReportResponse extends FlexibleDataTransferObject
{
    use Makeable;

    public bool $response;

    public string $message;

    public string $applicationId;

    public ResponseCode $responseCode;

    public string $filename;

    public string $file;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'responseCode' => ResponseCode::fromResponseCode($parameters['responseCode']),
            'filename' => $parameters['data']['report'],
            'file' => $parameters['data']['file'],
        ]));
    }
}
