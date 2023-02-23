<?php

declare(strict_types=1);

namespace App\Lenders\Wisr\Requests;

use App\Lenders\Wisr\Connectors\WisrConnector;
use App\Models\Application\Application;
use App\Nodifi\Lenders\Requests\SubmitApplicationRequest as BaseSubmitApplicationRequest;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class SubmitLoanApplicationRequest extends BaseSubmitApplicationRequest
{
    use HasJsonBody;

    protected ?string $connector = WisrConnector::class;

    protected ?string $method = Saloon::POST;

    public function __construct(
        Application $application,
        private string $wisrApplicationId
    ) {
        parent::__construct($application);
    }

    public function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'subscription-key' => $this->credentials->subscriptionKey,
            'partner-company-id' => $this->credentials->partnerCompanyId,
            'partner-id' => $this->credentials->partnerId,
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
