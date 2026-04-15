<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use App\Enums\FinancialMethod;
use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeHeavyVehicle;
use App\Enums\Quote\AssetTypeLeisure;
use App\Enums\Quote\AssetTypeOtherEquipment;
use App\Enums\Quote\BrokerageMethod;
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
use App\Nodifi\Support\FixedPayment;
use App\User;
use Brick\Math\BigDecimal;
use DateTimeInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;

/**
 * @mixin Request
 */
trait CreatesQuote
{
    public function quoteUser(): User
    {
        return $this->user();
    }

    public function name(): ?string
    {
        return $this->input('name');
    }

    public function description(): ?string
    {
        return $this->input('description') ?: null;
    }

    public function vehiclePurchasePrice(): ?float
    {
        return $this->input('purchasePrice');
    }

    public function payoutAmount(): int
    {
        return $this->integer('payoutAmount');
    }

    public function deposit(): ?int
    {
        return $this->input('deposit');
    }

    public function creditScore(): ?string
    {
        return $this->input('creditScore');
    }

    public function loanProduct(): LoanProduct
    {
        return LoanProduct::from($this->input('loanProduct'));
    }

    public function amountRequired(): float
    {
        return $this->float('amountRequired');
    }

    public function balloonRequested(): ?float
    {
        if ($this->filled('balloonRequested')) {
            return FixedPayment::forMethod(
                method: FinancialMethod::Dollar,
                amount: $this->money('balloonRequested'),
                ofAmount: $this->money('amountRequired'),
                percentage: BigDecimal::of($this->float('balloon.percentage') ?: 0),
            )->amount->toFloat();
        }

        return FixedPayment::forMethod(
            method: $this->enum('balloon.method', FinancialMethod::class) ?: FinancialMethod::Dollar,
            amount: $this->money('balloon.amount'),
            ofAmount: $this->money('amountRequired'),
            percentage: BigDecimal::of($this->float('balloon.percentage') ?: 0),
        )->amount->toFloat();
    }

    public function termRequestedInMonths(): TermRequested
    {
        return TermRequested::from($this->integer('termRequested'));
    }

    public function assetType(): AssetType
    {
        return AssetType::from($this->input('assetType'));
    }

    public function subAssetType(): AssetTypeLeisure|AssetTypeHeavyVehicle|AssetTypeOtherEquipment|null
    {
        return match (AssetType::from($this->assetType()->value)) {
            AssetType::LeisureGoods => AssetTypeLeisure::from($this->input('subAssetType')),
            AssetType::HeavyVehicles => AssetTypeHeavyVehicle::from($this->input('subAssetType')),
            AssetType::OtherEquipment => AssetTypeOtherEquipment::from($this->input('subAssetType')),
            default => null,
        };
    }

    public function propertyOwner(): ?bool
    {
        return $this->input('propertyOwner');
    }

    public function assetCondition(): Condition
    {
        return Condition::from($this->input('assetCondition'));
    }

    public function assetYear(): int
    {
        return $this->integer('assetYear');
    }

    public function assetRetailValue(): int
    {
        return $this->integer('assetRetailValue');
    }

    public function assetDealerValue(): ?int
    {
        return $this->integer('assetDealerValue') ?: null;
    }

    public function tradeInValue(): int
    {
        return $this->integer('tradeInValue');
    }

    public function vehicleKnown(): ?bool
    {
        return filled($this->input('assetNvic'));
    }

    public function paymentTerms(): PaymentTerm
    {
        return PaymentTerm::tryFrom($this->input('paymentTerms')) ?: PaymentTerm::inArrears();
    }

    public function nvic(): ?string
    {
        return $this->input('assetNvic') ?: null;
    }

    public function saleType(): SaleType
    {
        return SaleType::from($this->input('saleType'));
    }

    public function residentialStatus(): ResidentialSituation
    {
        return ResidentialSituation::from($this->input('residentialStatus'));
    }

    public function termCurrentResidential(): ?DateTimeInterface
    {
        return $this->input('termCurrentResidential') ? Date::parse($this->input('termCurrentResidential')) : null;
    }

    public function employmentStatus(): EmploymentJobStatus
    {
        return EmploymentJobStatus::from($this->input('employmentStatus'));
    }

    public function termCurrentEmployment(): ?DateTimeInterface
    {
        return $this->input('termCurrentEmployment') ? Date::parse($this->input('termCurrentEmployment')) : null;
    }

    public function creditStatus(): CreditStatus
    {
        return CreditStatus::from($this->input('creditStatus'));
    }

    public function previouslyBankrupt(): ?bool
    {
        return $this->boolean('previouslyBankrupt');
    }

    public function dateOfBirth(): ?DateTimeInterface
    {
        return $this->input('dateOfBirth') ? Date::parse($this->input('dateOfBirth')) : null;
    }

    public function customerDiscountRate(): ?string
    {
        return $this->input('customerDiscountRate');
    }

    public function requestedBrokerFee(): ?string
    {
        return $this->input('requestedBrokerFee');
    }

    public function oneScore(): ?int
    {
        return $this->input('oneScore');
    }

    public function negativeData(): ?int
    {
        return $this->input('negativeData');
    }

    public function vedaScore(): ?int
    {
        return $this->input('vedaScore');
    }

    public function brokeragePercentage(): ?float
    {
        return $this->input('brokeragePercentage');
    }

    public function brokerageAmount(): ?float
    {
        return $this->float('brokerageAmount') ?: null;
    }

    public function brokerageMethod(): ?BrokerageMethod
    {
        return $this->getBrokerageMethod($this->input('brokerageMethod'));
    }

    public function preferredRate(): ?string
    {
        return $this->input('preferredRate');
    }

    public function abnRegisteredTerm(): ?DateTimeInterface
    {
        return $this->input('abnRegisteredTerm') ? Date::parse($this->input('abnRegisteredTerm')) : null;
    }

    public function gstRegisteredTerm(): ?DateTimeInterface
    {
        return $this->input('gstRegisteredTerm') ? Date::parse($this->input('gstRegisteredTerm')) : null;
    }

    public function businessIncomeVerificationMethod(): ?IncomeVerificationMethod
    {
        return $this->input('businessIncomeVerificationMethod')
            ? IncomeVerificationMethod::from($this->input('businessIncomeVerificationMethod'))
            : null;
    }

    public function isGstRegistered(): ?bool
    {
        return $this->input('isGstRegistered');
    }

    public function template(): ?int
    {
        return $this->input('template') === true ? 1 : 0;
    }

    public function electricVehicle(): ?ElectricVehicle
    {
        return $this->input('electricVehicle')
            ? ElectricVehicle::tryFrom($this->input('electricVehicle'))
            : null;
    }

    public function hasCreditScore(): bool
    {
        return $this->boolean('hasCreditScore');
    }

    public function balloonMethod(): FinancialMethod
    {
        return $this->enum('balloon.method', FinancialMethod::class) ?: FinancialMethod::Dollar;
    }

    public function balloonPercentage(): float
    {
        return $this->float('balloon.percentage');
    }

    private function getBrokerageMethod(?string $method): ?BrokerageMethod
    {
        return match ($method) {
            'preferredRate' => null,
            '%' => BrokerageMethod::from($method),
            '$' => BrokerageMethod::from($method),
            default => null,
        };
    }
}
