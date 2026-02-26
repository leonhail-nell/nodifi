<?php

declare(strict_types=1);

namespace App\Autograb\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;

final class GetVehicleRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $vehicleId,
        protected readonly string $region = 'au',
    ) {}

    public function resolveEndpoint(): string
    {
        return '/v2/vehicles/'.$this->vehicleId;
    }

    public function defaultQuery(): array
    {
        return [
            'region' => $this->region,
            'features' => ['rrp'],
        ];
    }
}
