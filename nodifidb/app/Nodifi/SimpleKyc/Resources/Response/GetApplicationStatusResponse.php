<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class GetApplicationStatusResponse extends FlexibleDataTransferObject
{
    public const COMPLETE = 'complete';

    public const RESPONSE_OK = 'SKYC-200';

    public bool $response;

    public string $message;

    /** @var \App\Nodifi\SimpleKyc\Resources\OperationalStatus[] */
    public array $operationalStatus;

    public string $applicationStatus;

    public string $overallStatus;

    public string $applicationId;

    public string $responseCode;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'response' => data_get($parameters, 'response'),
            'message' => data_get($parameters, 'message'),
            'operationalStatus' => data_get($parameters, 'data.operationalStatus'),
            'applicationStatus' => data_get($parameters, 'data.applicationStatus'),
            'overallStatus' => data_get($parameters, 'data.overallStatus'),
            'applicationId' => data_get($parameters, 'applicationId'),
            'responseCode' => data_get($parameters, 'responseCode'),
        ]);
    }

    public function applicationComplete(): bool
    {
        return $this->applicationStatus === self::COMPLETE;
    }

    public function overallComplete(): bool
    {
        return $this->overallStatus === self::COMPLETE;
    }

    public function isOk(): bool
    {
        return $this->responseCode === self::RESPONSE_OK;
    }
}
