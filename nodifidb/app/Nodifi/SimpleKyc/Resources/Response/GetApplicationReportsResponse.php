<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class GetApplicationReportsResponse extends FlexibleDataTransferObject
{
    public bool $response;

    public string $message;

    public string $applicationId;

    public string $responseCode;

    /** @var \App\Nodifi\SimpleKyc\Resources\Report[] */
    public array $reports;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'response' => data_get($parameters, 'response'),
            'message' => data_get($parameters, 'message'),
            'applicationId' => data_get($parameters, 'applicationId'),
            'responseCode' => data_get($parameters, 'responseCode'),
            'reports' => data_get($parameters, 'data'),
        ]);
    }
}
