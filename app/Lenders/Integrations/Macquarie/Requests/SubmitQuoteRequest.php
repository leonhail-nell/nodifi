<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Macquarie\Connectors\MacquarieConnector;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Response\Quote;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\SubmitQuote;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use App\Models\Application\LenderSubmission;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class SubmitQuoteRequest extends AuthenticatedLenderRequest implements ShouldTraceRequest
{
    use HasJsonBody;
    use CastsToDto;

    protected ?string $connector = MacquarieConnector::class;

    /** @var \App\Lenders\Integrations\Macquarie\Credentials\Macquarie */
    protected Credentials $credentials;

    protected ?string $method = Saloon::POST;

    public function __construct(
        LenderSubmission $submission,
        protected string $accessToken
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

    public function defineEndpoint(): string
    {
        return '/leasing/v4/quotes';
    }

    public function payload(): array
    {
        return SubmitQuote::fromLoan($this->application->loan)->toArray();
    }

    protected function castToDto(SaloonResponse $response): Quote
    {
        return Quote::fromSaloon($response);
    }
}
