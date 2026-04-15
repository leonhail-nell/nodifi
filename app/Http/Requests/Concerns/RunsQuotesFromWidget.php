<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use App\Enums\FinancialMethod;
use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeLeisure;
use App\Enums\Quote\BrokerageMethod;
use App\Enums\Quote\ElectricVehicle;
use App\Enums\Quote\TermRequested;
use App\Enums\Widget\AssetType as WidgetAssetType;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use App\User;
use DateTimeInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;

/**
 * @mixin Request
 */
trait RunsQuotesFromWidget
{
    private const QUOTE_NAME = 'MyLeadGenerator Asset Finance Widget';

    public function quoteUser(): User
    {
        return $this->user();
    }

    public function name(): string
    {
        return static::QUOTE_NAME;
    }

    public function description(): ?string
    {
        return null;
    }

    public function vehiclePurchasePrice(): null
    {
        return null;
    }

    public function payoutAmount(): int
    {
        return 0;
    }

    public function deposit(): null
    {
        return null;
    }

    public function creditScore(): null
    {
        return null;
    }

    public function loanProduct(): LoanProduct
    {
        // The widget will always quote for consumer asset. It doesn't do commercial.
        return LoanProduct::consumerAsset();
    }

    public function amountRequired(): float
    {
        return $this->float('amount_required');
    }

    public function balloonRequested(): float
    {
        return $this->float('balloon_requested');
    }

    public function termRequestedInMonths(): TermRequested
    {
        return TermRequested::from($this->integer('term_requested') * 12);
    }

    public function assetType(): AssetType
    {
        return WidgetAssetType::from($this->input('asset_type'))->toAssetType();
    }

    public function subAssetType(): ?AssetTypeLeisure
    {
        return WidgetAssetType::from($this->input('asset_type'))->toAssetTypeLeisure();
    }

    public function propertyOwner(): null
    {
        return null;
    }

    public function assetCondition(): Condition
    {
        return Condition::from($this->input('asset_condition'));
    }

    public function assetYear(): int
    {
        return $this->integer('asset_year');
    }

    public function assetRetailValue(): int
    {
        return 0;
    }

    public function assetDealerValue(): ?int
    {
        return null;
    }

    public function saleType(): SaleType
    {
        return SaleType::from($this->input('sale_type'));
    }

    public function residentialStatus(): ResidentialSituation
    {
        return ResidentialSituation::from($this->input('residential_status'));
    }

    public function termCurrentResidential(): DateTimeInterface
    {
        return Date::parse($this->input('residential_move_in_date'));
    }

    public function employmentStatus(): EmploymentJobStatus
    {
        return EmploymentJobStatus::from($this->input('employment_status'));
    }

    public function termCurrentEmployment(): DateTimeInterface
    {
        return Date::parse($this->input('employment_start_date'));
    }

    public function creditStatus(): CreditStatus
    {
        return CreditStatus::from($this->input('credit_status'));
    }

    public function previouslyBankrupt(): bool
    {
        return $this->boolean('previously_bankrupt');
    }

    public function dateOfBirth(): ?DateTimeInterface
    {
        return Date::parse($this->input('date_of_birth'));
    }

    public function oneScore(): ?int
    {
        return null;
    }

    public function negativeData(): ?int
    {
        return null;
    }

    public function vedaScore(): ?int
    {
        return null;
    }

    public function tradeInValue(): int
    {
        return 0;
    }

    public function paymentTerms(): PaymentTerm
    {
        return PaymentTerm::inArrears();
    }

    public function vehicleKnown(): ?bool
    {
        return null;
    }

    public function brokeragePercentage(): ?float
    {
        return null;
    }

    public function brokerageMethod(): ?BrokerageMethod
    {
        return null;
    }

    public function brokerageAmount(): ?float
    {
        return null;
    }

    public function preferredRate(): ?string
    {
        return null;
    }

    public function nvic(): ?string
    {
        return null;
    }

    public function abnRegisteredTerm(): ?DateTimeInterface
    {
        return null;
    }

    public function gstRegisteredTerm(): ?DateTimeInterface
    {
        return null;
    }

    public function businessIncomeVerificationMethod(): ?IncomeVerificationMethod
    {
        return null;
    }

    public function isGstRegistered(): ?bool
    {
        return null;
    }

    public function customerDiscountRate(): string
    {
        return (string) $this
            ->secrets
            ->group()
            ->settings
            ->widget
            ->customerDiscountRate ?: '0';
    }

    public function requestedBrokerFee(): string
    {
        return (string) $this
            ->secrets
            ->group()
            ->settings
            ->widget
            ->originationFee ?: '0';
    }

    public function template(): ?int
    {
        return $this->integer('template');
    }

    public function electricVehicle(): ?ElectricVehicle
    {
        return null;
    }

    public function hasCreditScore(): bool
    {
        return false;
    }

    public function balloonMethod(): FinancialMethod
    {
        return FinancialMethod::tryFromNull($this->input('balloon.method')) ?: FinancialMethod::Dollar;
    }

    public function balloonPercentage(): float
    {
        return (float) $this->input('balloon.percentage') ?: 0;
    }
}
