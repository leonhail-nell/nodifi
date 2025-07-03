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

class EditQuoteRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => [
                'sometimes',
                'string',
                'between:0,32',
            ],
            'description' => [
                'string',
                'nullable',
                'between:0,64',
            ],
            'loanProduct' => [
                'sometimes',
                new AcceptedEnum(LoanProduct::class),
            ],
            'assetType' => [
                'sometimes',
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
                'sometimes',
                new AcceptedEnum(SaleType::class),
            ],
            'assetCondition' => [
                'sometimes',
                new AcceptedEnum(Condition::class),
            ],
            'nvic' => [
                'sometimes',
                'nullable',
                'string',
            ],
            'assetYear' => [
                'sometimes',
                'integer',
                'min:1900',
                'max:'.Date::now()->addYears(2)->year,
            ],
            'purchasePrice' => [
                'sometimes',
                'integer',
                'min:0',
                'max:10000000',
            ],
            'amountRequired' => [
                'sometimes',
                'integer',
                'min:0',
                'max:10000000',
            ],
            'deposit' => [
                'sometimes',
                'integer',
                'min:0',
                'max:10000000',
            ],
            'tradeInValue' => [
                'sometimes',
                'integer',
                'min:0',
                'max:10000000',
            ],
            'payoutAmount' => [
                'sometimes',
                'integer',
                'min:0',
                'max:10000000',
            ],
            'termRequested' => [
                'sometimes',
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
                'date_format:Y-m-d',
            ],
            'employmentStatus' => [
                'sometimes',
                new AcceptedEnum(EmploymentJobStatus::class),
            ],
            'residentialStatus' => [
                'sometimes',
                new AcceptedEnum(ResidentialSituation::class),
            ],
            'termCurrentResidential' => [
                'sometimes',
                'date',
            ],
            'termCurrentEmployment' => [
                'sometimes',
                'date',
            ],
            'propertyOwner' => [
                'sometimes',
                'nullable',
                'boolean',
            ],
            'creditStatus' => [
                'sometimes',
                new AcceptedEnum(CreditStatus::class),
            ],
            'previouslyBankrupt' => [
                'sometimes',
                'nullable',
                'boolean',
            ],
            'creditScore' => [
                'sometimes',
                'int',
                'between:-200,1200',
            ],
            'requestedBrokerFee' => [
                'sometimes',
                'int',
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
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'purchasePrice' => (int) $this->purchasePrice,
        ]);
    }
}
