<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Requests;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Wisr\Connectors\WisrConnector;
use App\Lenders\Integrations\Wisr\Credentials\Wisr;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckRateEstimateStatus;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use App\Models\Application\LenderSubmission;
use Saloon\Enums\Method;
use Saloon\Http\Response;

final class CheckRateEstimateStatusRequest extends AuthenticatedLenderRequest
{
    protected ?string $connector = WisrConnector::class;

    /** @var Wisr */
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
        return rescue(fn () => CheckRateEstimateStatus::fromSaloon($response));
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
        return "application/{$this->wisrApplicationId}/rateestimate";
    }
}
