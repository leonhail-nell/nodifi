<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Macquarie\Connectors\MacquarieConnector;
use App\Lenders\Integrations\Macquarie\Credentials\Macquarie;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\SubmitApplication as CommercialSubmitApplication;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer\SubmitApplication as ConsumerSubmitApplication;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Response\Quote;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use App\Models\Application\LenderSubmission;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

final class SubmitApplicationRequest extends AuthenticatedLenderRequest implements HasBody, ShouldTraceRequest
{
    use HasJsonBody;

    protected ?string $connector = MacquarieConnector::class;

    /** @var Macquarie */
    protected Credentials $credentials;

    protected Method $method = Method::POST;

    public function __construct(
        LenderSubmission $submission,
        protected string $accessToken,
        protected Quote $quote,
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
        return '/leasing/v4/applications';
    }

    protected function defaultBody(): array
    {
        $request = $this->application->isCommercial()
            ? CommercialSubmitApplication::fromApplicationQuote($this->application, $this->quote)
            : ConsumerSubmitApplication::fromApplicationQuote($this->application, $this->quote);

        return $request->toArray();
    }
}
