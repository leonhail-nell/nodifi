<?php

declare(strict_types=1);

namespace App\SMS\SaloonRequests;

use App\SMS\Connector\MagicSMSConnector;
use App\SMS\Data\SaloonResponses\SmsMagicStatus;
use Illuminate\Support\Collection;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response as SaloonResponse;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;
use Saloon\Traits\Request\HasConnector;
use Saloon\Traits\RequestProperties\HasDelay;

class SMSStatusRequest extends Request implements HasBody
{
    use AlwaysThrowOnErrors;
    use HasConnector;
    use HasDelay;
    use HasJsonBody;

    protected ?string $connector = MagicSMSConnector::class;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly array $ids,
    ) {}

    public function defaultHeaders(): array
    {
        return [
            'apikey' => config('sms.smsmagic.api_key'),
        ];
    }

    public function resolveEndpoint(): string
    {
        return '/sms/status';
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\SMS\Data\SaloonResponses\SmsMagicStatus>
     */
    public function createDtoFromResponse(SaloonResponse $response): Collection
    {
        return collect($response->json())
            ->map(SmsMagicStatus::fromSmsMagicStatus(...));
    }

    protected function defaultBody(): array
    {
        return [
            'sms_id_list' => $this->ids,
        ];
    }

    protected function defaultDelay(): ?int
    {
        // Default Delay due to id not being ready immediately once queued
        return 1000;
    }
}
