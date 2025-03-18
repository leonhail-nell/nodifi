<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Engagements;

use App\MyCRM\Data\Engagements\CommercialDealDetailsData;
use App\MyCRM\Request;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

class UpdateCommercialDealDetailsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PATCH;

    public function __construct(
        private int $engagementId,
        private CommercialDealDetailsData $data,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/commercial-deal/{$this->engagementId}/details";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->data->toArray();
    }
}
