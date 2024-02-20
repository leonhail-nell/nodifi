<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Requests;

use App\Nodifi\Enum\Kyc\SimpleKyc\ReportType;
use App\Nodifi\SimpleKyc\Verify\Resources\GetReportResponse;
use Saloon\Contracts\Response;

class GetReport extends Request
{
    public function __construct(
        private string $applicationId,
        private string $hash,
        private ReportType $type,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/get-report';
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return GetReportResponse::make($response->json());
    }

    protected function defaultBody(): array
    {
        return [
            'applicationId' => $this->applicationId,
            'hash' => $this->hash,
            'type' => $this->type->value,
        ];
    }
}
