<?php

declare(strict_types=1);

namespace App\Autograb\Requests;

use App\Autograb\Contracts\LogsAutograbRequest;
use App\Autograb\Enums\AutograbRequestType;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

final class ValuationPredictRequest extends Request implements HasBody, LogsAutograbRequest
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected readonly string $vehicleId,
        protected readonly string $region = 'au',
        protected readonly ?int $kms = null,
        protected readonly ?int $conditionScore = null,
        protected readonly ?string $state = null,
        protected readonly ?string $stateForPricing = null,
        protected readonly ?string $vin = null,
        protected readonly ?string $rego = null,
        protected readonly ?float $rrpAdjustment = null,
        protected readonly ?float $rrpOverwrite = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/v2/valuations/predict';
    }

    public function requestType(): AutograbRequestType
    {
        return AutograbRequestType::Valuation;
    }

    /** @return array<string, mixed> */
    public function loggableData(): array
    {
        return $this->defaultBody();
    }

    protected function defaultBody(): array
    {
        return [
            'vehicle_id' => $this->vehicleId,
            'region' => $this->region,
            'features' => ['rrp'],
            ...array_filter([
                'kms' => $this->kms,
                'condition_score' => $this->conditionScore,
                'state' => $this->state,
                'state_for_pricing' => $this->stateForPricing,
                'vin' => $this->vin,
                'rego' => $this->rego,
                'rrp_adjustment' => $this->rrpAdjustment,
                'rrp_overwrite' => $this->rrpOverwrite,
            ], fn ($value) => filled($value)),
        ];
    }
}
