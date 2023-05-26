<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Requests;

use App\Lenders\DataTransferObjects\RunQuoteResponse;
use App\Lenders\Integrations\MoneyPlace\Connectors\MoneyPlaceConnector;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\RunQuote;
use App\Lenders\Integrations\MoneyPlace\Enum\AddressStatus;
use App\Lenders\Integrations\MoneyPlace\Enum\AssetPurchaseType;
use App\Lenders\Integrations\MoneyPlace\Enum\Channel;
use App\Lenders\Integrations\MoneyPlace\Enum\Employment;
use App\Lenders\Integrations\MoneyPlace\Enum\MaritalStatus;
use App\Lenders\Integrations\MoneyPlace\Enum\Product;
use App\Lenders\Integrations\MoneyPlace\Enum\Purpose;
use App\Lenders\Requests\LenderQuoteRequest;
use Illuminate\Validation\Rule;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class RunQuoteRequest extends LenderQuoteRequest
{
    use CastsToDto;
    use HasJsonBody;

    protected ?string $connector = MoneyPlaceConnector::class;

    protected ?string $method = Saloon::POST;

    public function defaultData(): array
    {
        return $this->payload();
    }

    public function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'api-key' => config('services.money-place.api-key'),
        ];
    }

    public function defineEndpoint(): string
    {
        return 'quote';
    }

    protected function castToDto(SaloonResponse $response): RunQuoteResponse
    {
        return RunQuoteResponse::fromPlenti($response->json(), [
            'term' => $this->application->loan->requested_term_months,
        ]);
    }

    protected function payload(): array
    {
        return RunQuote::fromApplication($this->application)
            ->withPartnerCode(config('services.money-place.partner-code'))
            ->toArray();
    }

    protected function rules(): array
    {
        return [
            'partner_code' => [
                'required',
                'string',
            ],
            'channel' => [
                'required',
                Rule::in(Channel::toValues()),
            ],
            'product' => [
                'required',
                Rule::in(Product::toValues()),
            ],
            'amount' => [
                'required',
                'gte:5000',
                'lte:80000',
            ],
            'term' => [
                'required',
                Rule::in([3, 5, 7]),
            ],
            'purpose' => [
                'required',
                Rule::in(Purpose::toValues()),
            ],
            'dob' => [
                'required',
                'string',
            ],
            'marital_status' => [
                'required',
                Rule::in(MaritalStatus::toValues()),
            ],
            'dependants' => [
                'required',
                'gte:0',
                'lte:99',
            ],
            'employment' => [
                'required',
                Rule::in(Employment::toValues()),
            ],
            'net_annual_income' => [
                'required',
                'gte:20000',
                'lte:999999',
            ],
            'savings' => [
                'required',
                'gte:0',
                'lte:999999',
            ],
            'credit_card_balance' => [
                'required',
                'gte:0',
                'lte:999999',
            ],
            'personal_loan_balance' => [
                'required',
                'gte:0',
                'lte:999999',
            ],
            'address_status' => [
                'required',
                Rule::in(AddressStatus::toValues()),
            ],
            'broker_fee' => [
                'required',
                'gte:0',
                'lte:1990',
            ],
            'asset_purchase_type' => [
                'required_if:product,secured',
                Rule::in(AssetPurchaseType::toValues()),
            ],
            'equifax_score' => [
                'required',
                'gte:0',
                'lte:1200',
            ],
        ];
    }
}
