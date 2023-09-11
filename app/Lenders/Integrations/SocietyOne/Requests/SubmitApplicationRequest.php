<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\SocietyOne\Connectors\SocietyOneConnector;
use App\Lenders\Integrations\SocietyOne\DataTransferObjects\SubmitApplication;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use App\Models\Application\LenderSubmission;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class SubmitApplicationRequest extends AuthenticatedLenderRequest implements ShouldTraceRequest
{
    use HasJsonBody;

    protected ?string $connector = SocietyOneConnector::class;

    /** @var \App\Lenders\Integrations\SocietyOne\Credentials\SocietyOne */
    protected Credentials $credentials;

    protected ?string $method = Saloon::POST;

    public function __construct(
        LenderSubmission $submission,
        protected string $applicationQuoteId
    ) {
        parent::__construct($submission);
    }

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
