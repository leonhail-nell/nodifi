<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Requests;

use App\Nodifi\SimpleKyc\Verify\Resources\GetApplicationDataApiResponse;
use Saloon\Contracts\Response;

class GetApplicationData extends Request
{
    public function __construct(
        private string $applicationId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/get-data';
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return new GetApplicationDataApiResponse($response->json());
    }

    protected function defaultBody(): array
    {
        return [
            'applicationId' => $this->applicationId,
        ];
    }
}
