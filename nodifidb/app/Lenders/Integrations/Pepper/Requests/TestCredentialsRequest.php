<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Requests;

use App\Lenders\Requests\TestCredentialsRequest as BaseTestCredentialsRequest;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\Auth\TokenAuthenticator;
use Sammyjo20\Saloon\Interfaces\AuthenticatorInterface;
use Sammyjo20\Saloon\Traits\AuthenticatesRequests;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class TestCredentialsRequest extends BaseTestCredentialsRequest
{
    use HasJsonBody;
    use AuthenticatesRequests;

    protected ?string $connector = PepperConnector::class;

    protected ?string $method = Saloon::POST;

    public function defineEndpoint(): string
    {
        return '/v3/applications/supplierSearch';
    }

    public function defaultAuth(): ?AuthenticatorInterface
    {
        return new TokenAuthenticator(base64_encode(vsprintf('%s:%s', [
            config('services.pepper.client-id'),
            config('services.pepper.client-secret'),
        ])));
    }

    public function defaultData(): array
    {
        return [
            'brokerage' => 0,
            'loanWriter' => data_get($this->credentials, 'loan-writer'),
            'merchant' => data_get($this->credentials, 'merchant'),
            'originationFee' => 0,
            'paymentMode' => 'Advance',
            'product' => 'ConsumerLoan',
            'riskTier' => 'A',
            'structuredPayments' => 'no',
            'supplierType' => 'AssetSupplier',
            'term' => 60,
            'assets' => [[
                'balloonAmount' => 0,
                'category' => 0,
                'class' => 0,
                'deposit' => 60000,
                'totalAssetCost' => 0,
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
