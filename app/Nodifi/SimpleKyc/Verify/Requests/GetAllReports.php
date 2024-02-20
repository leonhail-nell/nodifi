<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Requests;

use App\Nodifi\SimpleKyc\Verify\Resources\GetAllReportsResponse;
use Saloon\Contracts\Response;

class GetAllReports extends Request
{
    public function __construct(
        private string $applicationId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/get-all-reports';
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return GetAllReportsResponse::make($response->json());
    }

    protected function defaultBody(): array
    {
        return [
            'applicationId' => $this->applicationId,
        ];
    }
}
