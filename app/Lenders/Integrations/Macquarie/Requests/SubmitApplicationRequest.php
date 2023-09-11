<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Macquarie\Connectors\MacquarieConnector;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\SubmitApplication as CommercialSubmitApplication;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer\SubmitApplication as ConsumerSubmitApplication;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Response\Quote;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use App\Models\Application\LenderSubmission;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class SubmitApplicationRequest extends AuthenticatedLenderRequest implements ShouldTraceRequest
{
    use HasJsonBody;

    protected ?string $connector = MacquarieConnector::class;

    /** @var \App\Lenders\Integrations\Macquarie\Credentials\Macquarie */
    protected Credentials $credentials;

    protected ?string $method = Saloon::POST;

    public function __construct(
        LenderSubmission $submission,
        protected string $accessToken,
        protected Quote $quote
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
        return '/leasing/v4/applications';
    }

    public function payload(): array
    {
        $request = $this->application->isCommercial()
            ? CommercialSubmitApplication::fromApplicationQuote($this->application, $this->quote)
            : ConsumerSubmitApplication::fromApplicationQuote($this->application, $this->quote);

        return $request->toArray();
    }
}
