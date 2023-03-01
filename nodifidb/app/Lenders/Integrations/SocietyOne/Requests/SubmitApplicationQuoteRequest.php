<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Requests;

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\SubmitApplicationQuote;
use App\Lenders\Requests\SubmitApplicationRequest as BaseSubmitApplicationRequest;
use App\Models\Application\Application;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class SubmitApplicationQuoteRequest extends BaseSubmitApplicationRequest
{
    use HasJsonBody;

    protected ?string $connector = Connector::class;

    protected ?string $method = Saloon::POST;

    public function __construct(Application $application)
    {
        parent::__construct($application);
    }

    public function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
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
