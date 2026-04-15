<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Requests;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Wisr\Connectors\WisrConnector;
use App\Lenders\Integrations\Wisr\Credentials\Wisr;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use App\Models\Application\LenderSubmission;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

final class DraftLoanApplicationRequest extends AuthenticatedLenderRequest implements HasBody
{
    use HasJsonBody;

    protected ?string $connector = WisrConnector::class;

    /** @var Wisr */
    protected Credentials $credentials;

    protected Method $method = Method::PUT;

    public function __construct(
        LenderSubmission $submission,
        protected string $wisrApplicationId,
        protected string $offerId,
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

    public function resolveEndpoint(): string
    {
        return "application/{$this->wisrApplicationId}";
    }

    protected function defaultBody(): array
    {
        return SubmitApplication::forRateEstimateOffer($this->offerId, $this->application)->toArray();
    }
}
