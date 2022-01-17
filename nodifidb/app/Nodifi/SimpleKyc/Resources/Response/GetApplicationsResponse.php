<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use App\Nodifi\SimpleKyc\Resources\Application;
use Spatie\DataTransferObject\DataTransferObject;

class GetApplicationsResponse extends DataTransferObject
{
    public bool $response;

    /** @var \App\Nodifi\SimpleKyc\Resources\Application[] */
    public $applications;

    public static function fromResponse(array $response): self
    {
        return new self([
            'response' => data_get($response, 'response'),
            'applications' => Application::arrayOf(data_get($response, 'data')),
        ]);
    }
}
