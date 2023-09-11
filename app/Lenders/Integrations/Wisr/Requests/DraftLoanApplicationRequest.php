<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Requests;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Wisr\Connectors\WisrConnector;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use App\Models\Application\LenderSubmission;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class DraftLoanApplicationRequest extends AuthenticatedLenderRequest
{
    use HasJsonBody;

    protected ?string $connector = WisrConnector::class;

    /** @var \App\Lenders\Integrations\Wisr\Credentials\Wisr */
    protected Credentials $credentials;

    protected ?string $method = Saloon::PUT;

    public function __construct(
        LenderSubmission $submission,
        protected string $wisrApplicationId,
        protected string $offerId
    ) {
        parent::__construct($submission);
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
        return "application/{$this->wisrApplicationId}";
    }

    public function payload(): array
    {
        return SubmitApplication::forRateEstimateOffer($this->offerId, $this->application)->toArray();
    }
}
