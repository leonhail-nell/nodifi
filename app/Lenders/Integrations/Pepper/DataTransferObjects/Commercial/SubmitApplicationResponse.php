<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial;

use Saloon\Contracts\Response;
use Spatie\DataTransferObject\DataTransferObject;

class SubmitApplicationResponse extends DataTransferObject
{
    public string $applicationNo;

    public string $requestId;

    public static function fromResponse(Response $response): static
    {
        return new static([
            'applicationNo' => (string) $response->json('application.applicationNo'),
            'requestId' => (string) $response->json('requestId'),
        ]);
    }
}
