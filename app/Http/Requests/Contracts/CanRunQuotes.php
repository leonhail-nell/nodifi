<?php

declare(strict_types=1);

namespace App\Http\Requests\Contracts;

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
use App\User;
use DateTimeInterface;

interface CanRunQuotes
{
    public function quoteUser(): User;

    public function name(): ?string;

    public function description(): ?string;

    public function loanProduct(): LoanProduct;

    public function amountRequired(): float;

    public function balloonRequested(): ?float;

    public function termRequestedInMonths(): TermRequested;

    public function assetType(): AssetType;

    public function subAssetType(): AssetTypeLeisure|AssetTypeHeavyVehicle|AssetTypeOtherEquipment|null;

    public function assetCondition(): Condition;

    public function assetYear(): int;

    public function assetRetailValue(): int;

    public function assetDealerValue(): ?int;

    public function nvic(): ?string;

    public function saleType(): SaleType;

    public function residentialStatus(): ResidentialSituation;

    public function termCurrentResidential(): ?DateTimeInterface;

    public function employmentStatus(): EmploymentJobStatus;

    public function termCurrentEmployment(): ?DateTimeInterface;

    public function creditStatus(): CreditStatus;

    public function propertyOwner(): ?bool;

    public function previouslyBankrupt(): ?bool;

    public function vehiclePurchasePrice(): ?float;

    public function deposit(): ?int;

    public function tradeInValue(): int;

    public function paymentTerms(): PaymentTerm;

    public function vehicleKnown(): ?bool;

    public function preferredRate(): ?string;

    public function payoutAmount(): int;

    public function creditScore(): ?string;

    public function dateOfBirth(): ?DateTimeInterface;

    public function customerDiscountRate(): ?string;

    public function requestedBrokerFee(): ?string;

    public function brokerageAmount(): ?float;

    public function brokerageMethod(): ?BrokerageMethod;

    public function abnRegisteredTerm(): ?DateTimeInterface;

    public function gstRegisteredTerm(): ?DateTimeInterface;

    public function businessIncomeVerificationMethod(): ?IncomeVerificationMethod;

    public function electricVehicle(): ?ElectricVehicle;

    public function isGstRegistered(): ?bool;

    public function template(): ?int;

    public function hasCreditScore(): bool;

    public function balloonMethod(): FinancialMethod;

    public function balloonPercentage(): float;
}
