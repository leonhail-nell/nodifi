<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Requests;

use App\Lenders\Integrations\Wisr\Connectors\WisrConnector;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication;
use App\Lenders\Requests\SubmitApplicationRequest;
use App\Models\Application\Application;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class DraftLoanApplicationRequest extends SubmitApplicationRequest
{
    use HasJsonBody;

    protected ?string $connector = WisrConnector::class;

    protected ?string $method = Saloon::PUT;

    private string $wisrApplicationId;

    private string $offerId;

    public function __construct(
        Application $application,
        string $wisrApplicationId,
        string $offerId
    ) {
        $this->wisrApplicationId = $wisrApplicationId;
        $this->offerId = $offerId;

        parent::__construct($application);
    }

    public function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'subscription-key' => config('services.wisr.subscription-key'),
            'partner-company-id' => config('services.wisr.partner-company-id'),
            'partner-id' => $this->credentials->partnerId,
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
