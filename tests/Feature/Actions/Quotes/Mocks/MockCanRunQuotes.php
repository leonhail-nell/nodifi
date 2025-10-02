<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Quotes\Mocks;

use App\Enums\FinancialMethod;
use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeLeisure;
use App\Enums\Quote\BrokerageMethod;
use App\Enums\Quote\ElectricVehicle;
use App\Enums\Quote\TermRequested;
use App\Enums\Widget\AssetType as WidgetAssetType;
use App\Http\Requests\Contracts\CanRunQuotes;
use App\Nodifi\Concerns\Makeable;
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
use Illuminate\Support\Facades\Date;

class MockCanRunQuotes implements CanRunQuotes
{
    use Makeable;

    public function __construct(private array $params) {}

    public function quoteUser(): User
    {
        return $this->params['quote_user'];
    }

    public function name(): string
    {
        return $this->params['name'];
    }

    public function description(): ?string
    {
        return $this->params['description'];
    }

    public function creditScore(): null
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

    public function loanProduct(): LoanProduct
    {
        return $this->params['loan_product'];
    }

    public function amountRequired(): float
    {
        return $this->params['amount_required'] ?: 0;
    }

    public function propertyOwner(): null
    {
        return null;
    }

    public function balloonRequested(): float
    {
        return $this->params['balloon_requested'];
    }

    public function termRequestedInMonths(): TermRequested
    {
        return TermRequested::from($this->params['term_requested']);
    }

    public function assetType(): AssetType
    {
        return WidgetAssetType::from($this->params['asset_type'])->toAssetType();
    }

    public function subAssetType(): ?AssetTypeLeisure
    {
        return WidgetAssetType::from($this->params['asset_type'])->toAssetTypeLeisure();
    }

    public function termCurrentResidential(): DateTimeInterface
    {
        return Date::parse($this->params['residential_move_in_date']);
    }

    public function termCurrentEmployment(): DateTimeInterface
    {
        return Date::parse($this->params['employment_start_date']);
    }

    public function assetCondition(): Condition
    {
        return $this->params['asset_condition'];
    }

    public function assetYear(): int
    {
        return $this->params['asset_year'];
    }

    public function assetDealerValue(): ?int
    {
        return $this->params['asset_dealer_value'] ?? null;
    }

    public function assetRetailValue(): int
    {
        return $this->params['asset_retail_value'] ?? 0;
    }

    public function saleType(): SaleType
    {
        return $this->params['sale_type'];
    }

    public function residentialStatus(): ResidentialSituation
    {
        return $this->params['residential_status'];
    }

    public function residentialMoveInDate(): DateTimeInterface
    {
        return $this->params['residential_move_in_date'];
    }

    public function employmentStatus(): EmploymentJobStatus
    {
        return $this->params['employment_status'];
    }

    public function employmentStartDate(): DateTimeInterface
    {
        return $this->params['employment_start_date'];
    }

    public function creditStatus(): CreditStatus
    {
        return $this->params['credit_status'];
    }

    public function previouslyBankrupt(): bool
    {
        return $this->params['previously_bankrupt'];
    }

    public function dateOfBirth(): DateTimeInterface
    {
        return $this->params['date_of_birth'];
    }

    public function customerDiscountRate(): string
    {
        return $this->params['customer_discount'];
    }

    public function requestedBrokerFee(): string
    {
        return $this->params['requested_broker_fee'];
    }

    public function nvic(): ?string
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

    public function preferredRate(): ?string
    {
        return null;
    }

    public function brokerageAmount(): ?float
    {
        return null;
    }

    public function brokerageMethod(): ?BrokerageMethod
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

    public function template(): ?int
    {
        return $this->params['template'];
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
        return FinancialMethod::Dollar;
    }

    public function balloonPercentage(): float
    {
        return 0;
    }
}
