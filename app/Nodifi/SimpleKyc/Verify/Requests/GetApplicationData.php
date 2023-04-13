<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Requests;

use App\Nodifi\SimpleKyc\Verify\Resources\GetApplicationDataApiResponse;
use Sammyjo20\Saloon\Http\SaloonResponse;

class GetApplicationData extends Request
{
    public function __construct(
        private string $applicationId
    ) {
    }

    public function defineEndpoint(): string
    {
        return '/get-data';
    }

    protected function castToDto(SaloonResponse $response): GetApplicationDataApiResponse
    {
        return new GetApplicationDataApiResponse($response->json());
    }

    public function defaultData(): array
    {
        return [
            'applicationId' => $this->applicationId,
        ];
    }
}
