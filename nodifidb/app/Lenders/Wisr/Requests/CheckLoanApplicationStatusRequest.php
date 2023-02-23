<?php

declare(strict_types=1);

namespace App\Lenders\Wisr\Requests;

use App\Lenders\Wisr\Connectors\WisrConnector;
use App\Lenders\Wisr\DataTransferObjects\Response\CheckLoanApplicationStatus;
use App\Models\Application\Application;
use App\Nodifi\Lenders\Requests\SubmitApplicationRequest as BaseSubmitApplicationRequest;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class CheckLoanApplicationStatusRequest extends BaseSubmitApplicationRequest
{
    use CastsToDto;
    use HasJsonBody;

    protected ?string $connector = WisrConnector::class;

    protected ?string $method = Saloon::GET;

    public function __construct(
        Application $application,
        private string $wisrApplicationId
    ) {
        parent::__construct($application);
    }

    protected function castToDto(SaloonResponse $response): CheckLoanApplicationStatus
    {
        return CheckLoanApplicationStatus::fromSaloon($response);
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
        return "application/{$this->wisrApplicationId}";
    }

    public function payload(): array
    {
        return [];
    }
}
