<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\SocietyOne\Connectors\SocietyOneConnector;
use App\Lenders\Integrations\SocietyOne\DataTransferObjects\SubmitApplicationQuote;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class SubmitApplicationQuoteRequest extends AuthenticatedLenderRequest implements ShouldTraceRequest
{
    use HasJsonBody;

    protected ?string $connector = SocietyOneConnector::class;

    /** @var \App\Lenders\Integrations\SocietyOne\Credentials\SocietyOne */
    protected Credentials $credentials;

    protected ?string $method = Saloon::POST;

    public function defaultHeaders(): array
    {
        return [
            'x-aggregator-id' => $this->credentials->aggregatorId,
            'x-broker-id' => $this->credentials->brokerId,
            'x-api-key' => $this->credentials->apiKey,
        ];
    }

    public function defineEndpoint(): string
    {
        return '/get-quote';
    }

    public function payload(): array
    {
        return SubmitApplicationQuote::fromModel($this->application)->toArray();
    }
}
