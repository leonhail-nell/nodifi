<?php

declare(strict_types=1);

namespace App\Autograb\Requests;

use App\Autograb\Contracts\LogsAutograbRequest;
use App\Autograb\Enums\AutograbRequestType;
use Saloon\Enums\Method;
use Saloon\Http\Request;

final class GetVehicleByRegoRequest extends Request implements LogsAutograbRequest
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

    public function requestType(): AutograbRequestType
    {
        return AutograbRequestType::VehicleDetail;
    }

    /** @return array<string, mixed> */
    public function loggableData(): array
    {
        return ['rego' => $this->rego, 'state' => $this->state];
    }
}
