<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Brokers;

use App\MyCRM\Request;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

class GetBrokerServicePlanDetailsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::GET;

    public function __construct(private int $brokerOrgId) {}

    public function resolveEndpoint(): string
    {
        return '/broker-org/bulk-service-plan-details';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return [
            'orgIds' => [
                $this->brokerOrgId,
            ],
        ];
    }
}
