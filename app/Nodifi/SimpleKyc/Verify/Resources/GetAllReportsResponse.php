<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Kyc\SimpleKyc\ResponseCode;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class GetAllReportsResponse extends FlexibleDataTransferObject
{
    use Makeable;

    public bool $response;

    public string $message;

    public string $applicationId;

    public ResponseCode $responseCode;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Report[] */
    public array $data;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'responseCode' => ResponseCode::fromResponseCode($parameters['responseCode']),
        ]));
    }
}
