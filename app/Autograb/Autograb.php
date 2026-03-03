<?php

declare(strict_types=1);

namespace App\Autograb;

use App\Autograb\Contracts\LogsAutograbRequest;
use App\Autograb\Models\AutograbApiLog;
use App\Autograb\Resources\Facets;
use App\Autograb\Resources\Vehicles;
use Illuminate\Container\Attributes\Config;
use Saloon\Http\Connector;
use Saloon\Http\PendingRequest;
use Saloon\Http\Response;
use Saloon\Traits\Plugins\AcceptsJson;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;
use SensitiveParameter;

class Autograb extends Connector
{
    use AcceptsJson;
    use AlwaysThrowOnErrors;

    private int|string|null $userId = null;

    public function __construct(
        #[Config('services.autograb.base_url')]
        protected readonly string $baseUrl = '',
        #[SensitiveParameter]
        #[Config('services.autograb.api_key')]
        protected readonly string $apiKey = '',
    ) {}

    public function forUser(int|string $userId): static
    {
        $this->userId = $userId;

        return $this;
    }

    public function boot(PendingRequest $pendingRequest): void
    {
        $pendingRequest->middleware()->onResponse(function (Response $response) {
            $request = $response->getRequest();

            if (! $request instanceof LogsAutograbRequest) {
                return;
            }

            if ($this->userId === null) {
                return;
            }

            AutograbApiLog::create([
                'user_id' => $this->userId,
                'type' => $request->requestType(),
                'request_data' => $request->loggableData(),
                'response_data' => $response->json(),
            ]);
        });
    }

    public function resolveBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function defaultHeaders(): array
    {
        return [
            'ApiKey' => $this->apiKey,
        ];
    }

    public function facets(): Facets
    {
        return new Facets($this);
    }

    public function vehicles(): Vehicles
    {
        return new Vehicles($this);
    }
}
