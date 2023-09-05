<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Requests;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Wisr\Connectors\WisrConnector;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use App\Models\Application\Application;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class SubmitLoanApplicationRequest extends AuthenticatedLenderRequest
{
    use HasJsonBody;

    protected ?string $connector = WisrConnector::class;

    /** @var \App\Lenders\Integrations\Wisr\Credentials\Wisr */
    protected Credentials $credentials;

    protected ?string $method = Saloon::POST;

    public function __construct(
        Application $application,
        protected string $wisrApplicationId
    ) {
        parent::__construct($application);
    }

    public function defaultHeaders(): array
    {
        return [
            'partner-id' => $this->credentials->partnerId,
            'partner-company-id' => $this->credentials->partnerCompanyId,
        ];
    }

    public function defineEndpoint(): string
    {
        return "application/{$this->wisrApplicationId}/submit";
    }

    public function payload(): array
    {
        return [];
    }
}
