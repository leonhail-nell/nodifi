<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Requests\Consumer;

use App\Lenders\Integrations\Pepper\Connectors\PepperConnector;
use App\Lenders\Requests\TestCredentialsRequest as BaseTestCredentialsRequest;
use Illuminate\Support\Facades\Date;
use Saloon\Contracts\Authenticator;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Auth\BasicAuthenticator;
use Saloon\Traits\Auth\AuthenticatesRequests;
use Saloon\Traits\Body\HasJsonBody;

class TestCredentialsRequest extends BaseTestCredentialsRequest implements HasBody
{
    use AuthenticatesRequests;
    use HasJsonBody;

    protected ?string $connector = PepperConnector::class;

    protected Method $method = Method::POST;

    public function resolveEndpoint(): string
    {
        return 'applications/pricingPlan';
    }

    protected function defaultAuth(): ?Authenticator
    {
        return new BasicAuthenticator(
            config('services.pepper.client-id'),
            config('services.pepper.client-secret')
        );
    }

    protected function defaultBody(): array
    {
        return [
            'brokerage' => 0,
            'loanWriter' => $this->credentials->loanWriter,
            'merchant' => $this->credentials->merchant,
            'originationFee' => 0,
            'paymentMode' => 'Advance',
            'product' => 'ConsumerLoan',
            'riskTier' => 'A',
            'structuredPayments' => 'no',
            'supplierType' => 'AssetSupplier',
            'term' => 60,
            'assets' => [[
                'balloonAmount' => 0,
                'category' => 'MOTORVEHICLE',
                'class' => 'New',
                'deposit' => 0,
                'totalAssetCost' => 6000,
                'type' => 'MOTORVEHICLE',
                'year' => Date::now()->format('Y'),
                'tradeIn' => [
                    'payoutAmount' => 0,
                    'value' => 0,
                ],
            ]],
        ];
    }
}
