<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Macquarie\Connectors\MacquarieConnector;
use App\Lenders\Integrations\Macquarie\Credentials\Macquarie;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Response\Quote;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\SubmitQuote;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use App\Models\Application\LenderSubmission;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

final class SubmitQuoteRequest extends AuthenticatedLenderRequest implements HasBody, ShouldTraceRequest
{
    use HasJsonBody;

    protected ?string $connector = MacquarieConnector::class;

    /** @var Macquarie */
    protected Credentials $credentials;

    protected Method $method = Method::POST;

    public function __construct(
        LenderSubmission $submission,
        protected string $accessToken,
    ) {
        parent::__construct($submission);
    }

    public function defaultHeaders(): array
    {
        return [
            'Authorization' => 'Bearer '.$this->accessToken,
            'access_token' => $this->credentials->accessToken,
        ];
    }

    public function resolveEndpoint(): string
    {
        return '/leasing/v4/quotes';
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return Quote::fromSaloon($response);
    }

    protected function defaultBody(): array
    {
        return SubmitQuote::fromLoan($this->application->loan)->toArray();
    }
}
