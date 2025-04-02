<?php

declare(strict_types=1);

namespace App\SMS\SaloonRequests;

use App\SMS\Connector\MagicSMSConnector;
use App\SMS\Data\SaloonResponses\SmsMagicStatusData;
use App\SMS\Enums\SmsStatus;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response as SaloonResponse;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;
use Saloon\Traits\Request\HasConnector;
use Saloon\Traits\RequestProperties\HasDelay;
use Spatie\LaravelData\DataCollection;

class SMSStatusRequest extends Request implements HasBody
{
    use AlwaysThrowOnErrors;
    use HasConnector;
    use HasDelay;
    use HasJsonBody;

    protected ?string $connector = MagicSMSConnector::class;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $id,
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
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\SMS\Data\SaloonResponses\SmsMagicStatusData>
     */
    public function createDtoFromResponse(SaloonResponse $response): DataCollection
    {
        return SmsMagicStatusData::collection(
            collect($response->json())
                ->map(fn (array $smsMagicStatus) => SmsMagicStatusData::fromSmsMagicStatus($smsMagicStatus))
        );
    }

    public function hasRequestFailed(SaloonResponse $response): ?bool
    {
        $smsMagicResponse = $response->dto()[0];

        return $smsMagicResponse->smsStatus() === SmsStatus::Sending;
    }

    protected function defaultBody(): array
    {
        return [
            'sms_id_list' => [$this->id],
        ];
    }

    protected function defaultDelay(): ?int
    {
        // Default Delay due to id not being ready immediately once queued
        return 1000;
    }
}
