<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\Requests\SocietyOne;

use App\Models\Application\Application;
use App\Nodifi\Lenders\Connectors\SocietyOneConnector;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOne\SubmitApplication;
use App\Nodifi\Lenders\Requests\SubmitApplicationRequest as BaseSubmitApplicationRequest;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class SubmitApplicationRequest extends BaseSubmitApplicationRequest
{
    use HasJsonBody;

    protected ?string $connector = SocietyOneConnector::class;

    protected ?string $method = Saloon::POST;

    private string $applicationQuoteId;

    public function __construct(
        Application $application,
        string $applicationQuoteId
    ) {
        $this->applicationQuoteId = $applicationQuoteId;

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
        return '/submit-application';
    }

    public function payload(): array
    {
        return SubmitApplication::fromModel(
            $this->application,
            $this->applicationQuoteId
        )->toArray();
    }
}
