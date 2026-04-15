<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\SocietyOne\Connectors\SocietyOneConnector;
use App\Lenders\Integrations\SocietyOne\Credentials\SocietyOne;
use App\Lenders\Integrations\SocietyOne\DataTransferObjects\SubmitApplicationQuote;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

class SubmitApplicationQuoteRequest extends AuthenticatedLenderRequest implements HasBody, ShouldTraceRequest
{
    use HasJsonBody;

    protected ?string $connector = SocietyOneConnector::class;

    /** @var SocietyOne */
    protected Credentials $credentials;

    protected Method $method = Method::POST;

    public function defaultHeaders(): array
    {
        return [
            'x-aggregator-id' => $this->credentials->aggregatorId,
            'x-broker-id' => $this->credentials->brokerId,
            'x-api-key' => $this->credentials->apiKey,
        ];
    }

    public function resolveEndpoint(): string
    {
        return '/get-quote';
    }

    protected function defaultBody(): array
    {
        return SubmitApplicationQuote::fromModel($this->application)->toArray();
    }
}
