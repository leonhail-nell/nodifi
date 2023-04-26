<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Requests;

use App\Nodifi\SimpleKyc\Verify\Resources\GetAllReportsResponse;
use Sammyjo20\Saloon\Http\SaloonResponse;

class GetAllReports extends Request
{
    public function __construct(
        private string $applicationId
    ) {
    }

    public function defineEndpoint(): string
    {
        return '/get-all-reports';
    }

    protected function castToDto(SaloonResponse $response): GetAllReportsResponse
    {
        return GetAllReportsResponse::make($response->json());
    }

    public function defaultData(): array
    {
        return [
            'applicationId' => $this->applicationId,
        ];
    }
}
