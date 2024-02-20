<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Requests;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Wisr\Connectors\WisrConnector;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckLoanApplicationStatus;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use App\Models\Application\LenderSubmission;
use Saloon\Contracts\Response;
use Saloon\Enums\Method;

final class CheckLoanApplicationStatusRequest extends AuthenticatedLenderRequest
{
    protected ?string $connector = WisrConnector::class;

    /** @var \App\Lenders\Integrations\Wisr\Credentials\Wisr */
    protected Credentials $credentials;

    protected Method $method = Method::GET;

    public function __construct(
        LenderSubmission $submission,
        protected string $wisrApplicationId,
    ) {
        parent::__construct($submission);
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return rescue(fn () => CheckLoanApplicationStatus::fromSaloon($response));
    }

    public function defaultHeaders(): array
    {
        return [
            'partner-id' => $this->credentials->partnerId,
            'partner-company-id' => $this->credentials->partnerCompanyId,
        ];
    }

    public function resolveEndpoint(): string
    {
        return "application/{$this->wisrApplicationId}";
    }

    protected function defaultBody(): array
    {
        return [];
    }
}
