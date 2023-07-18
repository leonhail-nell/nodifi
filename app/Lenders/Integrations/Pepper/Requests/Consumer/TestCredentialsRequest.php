<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Requests\Consumer;

use App\Lenders\Integrations\Pepper\Connectors\PepperConnector;
use App\Lenders\Requests\TestCredentialsRequest as BaseTestCredentialsRequest;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\Auth\BasicAuthenticator;
use Sammyjo20\Saloon\Interfaces\AuthenticatorInterface;
use Sammyjo20\Saloon\Traits\AuthenticatesRequests;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class TestCredentialsRequest extends BaseTestCredentialsRequest
{
    use AuthenticatesRequests;
    use HasJsonBody;

    protected ?string $connector = PepperConnector::class;

    protected ?string $method = Saloon::POST;

    public function defineEndpoint(): string
    {
        return 'applications/pricingPlan';
    }

    public function defaultAuth(): ?AuthenticatorInterface
    {
        return new BasicAuthenticator(
            config('services.pepper.client-id'),
            config('services.pepper.client-secret')
        );
    }

    public function defaultData(): array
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
                'year' => '2022',
                'tradeIn' => [
                    'payoutAmount' => 0,
                    'value' => 0,
                ],
            ]],
        ];
    }
}
