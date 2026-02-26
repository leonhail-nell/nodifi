<?php

declare(strict_types=1);

namespace App\Autograb\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;

final class GetVehicleByRegoRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $rego,
        protected readonly string $state,
        protected readonly string $region = 'au',
    ) {}

    public function resolveEndpoint(): string
    {
        return '/v2/vehicles/registrations/'.$this->rego;
    }

    public function defaultQuery(): array
    {
        return [
            'region' => $this->region,
            'state' => $this->state,
        ];
    }
}
