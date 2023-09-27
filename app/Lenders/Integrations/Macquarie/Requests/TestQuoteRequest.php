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
            'asset_cost' => '25000.00',
            'asset_cost_gst' => '2272.72',
            'asset_subtype' => 'MOTOV_CARS_-_HIRE_&_TRAVELLERS_AU',
            'basis' => 'ARREARS',
            'origination_fee' => '452.20',
            'cash_deposit' => '200.00',
            'direct_debit' => 'NO',
            'application_fee' => '250.00',
            'effective_rate' => '7.50',
            'finance_type' => 'CHATTEL_MORTGAGE',
            'fin_lodge_fee' => 'YES',
            'condition' => 'NEW',
            'num_of_assets' => 1,
            'payment_frequency' => 'MONTHLY',
            'residual_type' => 'AMOUNT',
            'sale_type' => 'DEALER_WITH_ABN',
            'solve_for' => 'SOLVE_BROKERAGE_AMOUNT',
            'state' => 'SOUTH_AUSTRALIA',
            'term' => '36',
            'trade_in' => '550.00',
            'asset_known' => 'NO',
            'property_ownership' => 'YES',
            'lvr_band' => 'BAND_A',
            'payout_amount' => '1000.00',
            'residual_value' => '200.00',
            'customer_rate_discount' => '2.00',
            'bureau_score' => 800,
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
