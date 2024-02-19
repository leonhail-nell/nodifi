<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Requests;

use App\Lenders\Integrations\Macquarie\Connectors\MacquarieConnector;
use App\Lenders\Integrations\Macquarie\Credentials\Macquarie;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Auth\AuthenticatesRequests;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Request\HasConnector;

class TestQuoteRequest extends Request implements HasBody
{
    use AuthenticatesRequests;
    use HasConnector;
    use HasJsonBody;

    protected ?string $connector = MacquarieConnector::class;

    protected Method $method = Method::POST;

    public function __construct(
        protected Macquarie $credentials,
        protected string $accessToken,
    ) {
    }

    public function defaultHeaders(): array
    {
        return [
            'Authorization' => 'Bearer '.$this->accessToken,
            'access_token' => $this->credentials->accessToken,
        ];
    }

    public function resolveEndpoint(): string
    {
        return '/leasing/v4/quotes';
    }

    protected function defaultBody(): array
    {
        return [
            'asset_cost' => '45000.00',
            'asset_cost_gst' => '4090.90',
            'asset_subtype' => 'MOTOV_CARS_-_OTHER_CARS_AU',
            'basis' => 'ARREARS',
            'origination_fee' => '452.20',
            'cash_deposit' => '10000.00',
            'direct_debit' => 'YES',
            'application_fee' => '250.00',
            'finance_type' => 'CONSUMER_LOAN',
            'fin_lodge_fee' => 'YES',
            'condition' => 'NEW',
            'num_of_assets' => 1,
            'payment_frequency' => 'MONTHLY',
            'residual_type' => 'AMOUNT',
            'sale_type' => 'PRIVATE_NO_ABN',
            'solve_for' => 'SOLVE_BROKERAGE_NPV',
            'state' => 'WESTERN_AUSTRALIA',
            'term' => '36',
            'trade_in' => '15000.00',
            'asset_known' => 'YES',
            'property_ownership' => 'YES',
            'lvr_band' => 'BAND_A',
            'payout_amount' => '2000.00',
            'residual_value' => '3000.00',
            'customer_rate_discount' => '0.00',
            'bureau_score' => 999,
            'assets' => [
                [
                    'year_of_manufacture' => 2021,
                    'nvic' => '0DCN23',
                    'odometer_reading' => 5000,
                ],
            ],
        ];
    }
}
