<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use App\Nodifi\SimpleKyc\Resources\Application;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class GetApplicationsResponse extends FlexibleDataTransferObject
{
    public bool $response;

    public ?string $message;

    /** @var \App\Nodifi\SimpleKyc\Resources\Application[] */
    public array $applications;

    public static function fromResponse(array $response): self
    {
        return new self([
            'response' => data_get($response, 'response'),
            'message' => data_get($response, 'message'),
            'applications' => Application::arrayOf(data_get($response, 'data') ?? []),
        ]);
    }
}
