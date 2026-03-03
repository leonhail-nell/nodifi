<?php

declare(strict_types=1);

namespace App\Autograb\Requests;

use App\Autograb\Contracts\LogsAutograbRequest;
use App\Autograb\Enums\AutograbRequestType;
use Saloon\Enums\Method;
use Saloon\Http\Request;

final class GetVehicleByVinRequest extends Request implements LogsAutograbRequest
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $vin,
        protected readonly string $region = 'au',
    ) {}

    public function resolveEndpoint(): string
    {
        return '/v2/vehicles/vins/'.$this->vin;
    }

    public function defaultQuery(): array
    {
        return [
            'region' => $this->region,
        ];
    }

    public function requestType(): AutograbRequestType
    {
        return AutograbRequestType::VehicleDetail;
    }

    /** @return array<string, mixed> */
    public function loggableData(): array
    {
        return ['vin' => $this->vin];
    }
}
