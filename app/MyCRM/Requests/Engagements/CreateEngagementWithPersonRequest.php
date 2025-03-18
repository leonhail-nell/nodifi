<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Engagements;

use App\MyCRM\Data\Engagements\CreateEngagementWithPersonData;
use App\MyCRM\Request;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

class CreateEngagementWithPersonRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected CreateEngagementWithPersonData $data,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/contact/engagement/asset-finance/person';
    }

    /**
     * @return array<array-key, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->data->toArray();
    }
}
