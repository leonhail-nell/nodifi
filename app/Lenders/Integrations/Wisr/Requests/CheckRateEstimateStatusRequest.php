<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Requests;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Wisr\Connectors\WisrConnector;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckRateEstimateStatus;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use App\Models\Application\LenderSubmission;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class CheckRateEstimateStatusRequest extends AuthenticatedLenderRequest
{
    use CastsToDto;
    use HasJsonBody;

    protected ?string $connector = WisrConnector::class;

    /** @var \App\Lenders\Integrations\Wisr\Credentials\Wisr */
    protected Credentials $credentials;

    protected ?string $method = Saloon::GET;

    public function __construct(
        LenderSubmission $submission,
        protected string $wisrApplicationId
    ) {
        parent::__construct($submission);
    }

    protected function castToDto(SaloonResponse $response): CheckRateEstimateStatus
    {
        return CheckRateEstimateStatus::fromSaloon($response);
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
        return "application/{$this->wisrApplicationId}/rateestimate";
    }

    public function payload(): array
    {
        return [];
    }
}
