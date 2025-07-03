<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Quotes;

use App\Enums\FinancialMethod;
use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeHeavyVehicle;
use App\Enums\Quote\AssetTypeLeisure;
use App\Enums\Quote\AssetTypeOtherEquipment;
use App\Enums\Quote\ElectricVehicle;
use App\Enums\Quote\TermRequested;
use App\Http\Requests\Concerns\CreatesQuote;
use App\Http\Requests\Contracts\CanRunQuotes;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class RunQuoteRequest extends FormRequest implements CanRunQuotes
{
    use CreatesQuote;

    public function rules(): array
    {
        return [
            'name' => [
                'sometimes',
                'nullable',
                'string',
                'between:0,32',
            ],
            'description' => [
                'nullable',
                'string',
                'between:0,64',
            ],
            'loanProduct' => [
                'required',
                new AcceptedEnum(LoanProduct::class),
            ],
            'assetType' => [
                'required',
                new Enum(AssetType::class),
            ],
            'subAssetType' => [
                'sometimes',
                'nullable',
                Rule::in([
                    ...AssetTypeLeisure::cases(),
                    ...AssetTypeHeavyVehicle::cases(),
                    ...AssetTypeOtherEquipment::cases(),
                ]),
            ],
            'saleType' => [
                'required',
                new AcceptedEnum(SaleType::class),
            ],
            'assetCondition' => [
                'required',
                new AcceptedEnum(Condition::class),
            ],
            'assetNvic' => [
                'sometimes',
                'nullable',
                'string',
            ],
            'assetRetailValue' => [
                'sometimes',
                'integer',
                'min:0',
                'max:10000000',
            ],
            'assetDealerValue' => [
                'sometimes',
                'integer',
                'min:0',
                'max:10000000',
            ],
            'assetYear' => [
                'sometimes',
                'integer',
                'min:1900',
                'max:'.Date::now()->addYears(2)->year,
            ],
            'purchasePrice' => [
                'required',
                'integer',
                'min:0',
                'max:10000000',
            ],
            'amountRequired' => [
                'required',
                'integer',
                'min:0',
                'max:10000000',
            ],
            'deposit' => [
                'required',
                'integer',
                'min:0',
                'max:10000000',
            ],
            'tradeInValue' => [
                'required',
                'integer',
                'min:0',
                'max:10000000',
            ],
            'payoutAmount' => [
                'required',
                'integer',
                'min:0',
                'max:10000000',
            ],
            'termRequested' => [
                'required',
                'integer',
                new Enum(TermRequested::class),
            ],
            'balloon' => [
                'nullable',
                'array:method,amount,percentage',
            ],
            'balloon.method' => [
                'nullable',
                Rule::enum(FinancialMethod::class),
            ],
            'balloon.amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'balloon.percentage' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'paymentTerms' => [
                'sometimes',
                'nullable',
                new AcceptedEnum(PaymentTerm::class),
            ],
            'businessIncomeVerificationMethod' => [
                'sometimes',
                new AcceptedEnum(IncomeVerificationMethod::class),
            ],
            'abnRegisteredTerm' => [
                'sometimes',
                'date_format:Y-m-d',
            ],
            'gstRegisteredTerm' => [
                'sometimes',
                'date_format:Y-m-d',
            ],
            'dateOfBirth' => [
                'sometimes',
                'nullable',
                'date_format:Y-m-d',
            ],
            'employmentStatus' => [
                'required',
                new AcceptedEnum(EmploymentJobStatus::class),
            ],
            'residentialStatus' => [
                'required',
                new AcceptedEnum(ResidentialSituation::class),
            ],
            'propertyOwner' => [
                'required',
                'boolean',
            ],
            'creditStatus' => [
                'required',
                new AcceptedEnum(CreditStatus::class),
            ],
            'previouslyBankrupt' => [
                'required',
                'boolean',
            ],
            'isGstRegistered' => [
                'sometimes',
                'nullable',
                'boolean',
            ],
            'creditScore' => [
                'sometimes',
                'numeric',
            ],
            'requestedBrokerFee' => [
                'sometimes',
                'numeric',
            ],
            'brokerageAmount' => [
                'sometimes',
                'nullable',
                'numeric',
            ],
            'customerDiscountRate' => [
                'sometimes',
                'nullable',
                'numeric',
            ],
            'preferredRate' => [
                'sometimes',
                'nullable',
                'numeric',
            ],
            'template' => [
                'sometimes',
                'boolean',
            ],
            'brokerageMethod' => [
                'sometimes',
                'nullable',
                Rule::in([
                    '$',
                    '%',
                    'preferredRate',
                ]),
            ],
            'electricVehicle' => [
                'sometimes',
                'nullable',
                new Enum(ElectricVehicle::class),
            ],
            'hasCreditScore' => [
                'sometimes',
                'nullable',
                'boolean',
            ],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'purchasePrice' => (int) $this->purchasePrice,
        ]);
    }
}
