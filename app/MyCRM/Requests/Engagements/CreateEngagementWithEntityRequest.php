<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Engagements;

use App\MyCRM\Data\Engagements\CreateEngagementWithEntityData;
use App\MyCRM\Request;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Plugins\HasTimeout;

class CreateEngagementWithEntityRequest extends Request implements HasBody
{
    use HasJsonBody;
    use HasTimeout;

    protected Method $method = Method::POST;

    protected int $connectTimeout = 30;

    protected int $requestTimeout = 60;

    public function __construct(
        protected CreateEngagementWithEntityData $data,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/contact/engagement/asset-finance/entity';
    }

    /**
     * @return array<array-key, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->data->toArray();
    }
}
