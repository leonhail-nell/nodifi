<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Requests;

use App\Nodifi\Enum\Kyc\SimpleKyc\ReportType;
use App\Nodifi\SimpleKyc\Verify\Resources\GetReportResponse;
use Sammyjo20\Saloon\Http\SaloonResponse;

class GetReport extends Request
{
    public function __construct(
        private string $applicationId,
        private string $hash,
        private ReportType $type
    ) {
    }

    public function defineEndpoint(): string
    {
        return '/get-report';
    }

    protected function castToDto(SaloonResponse $response): GetReportResponse
    {
        return GetReportResponse::make($response->json());
    }

    public function defaultData(): array
    {
        return [
            'applicationId' => $this->applicationId,
            'hash' => $this->hash,
            'type' => $this->type->value,
        ];
    }
}
