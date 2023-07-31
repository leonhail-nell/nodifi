<?php

declare(strict_types=1);

namespace App\Http\Requests\Contracts;

use App\Enums\Widget\AssetType;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use App\User;
use DateTimeInterface;

interface CanRunQuotes
{
    public function quoteUser(): User;

    public function name(): string;

    public function loanProduct(): LoanProduct;

    public function amountRequired(): int;

    public function balloonRequested(): int;

    public function termRequestedInMonths(): int;

    public function assetType(): AssetType;

    public function assetCondition(): Condition;

    public function assetYear(): int;

    public function saleType(): SaleType;

    public function residentialStatus(): ResidentialSituation;

    public function residentialMoveInDate(): DateTimeInterface;

    public function employmentStatus(): EmploymentJobStatus;

    public function employmentStartDate(): DateTimeInterface;

    public function creditStatus(): CreditStatus;

    public function previouslyBankrupt(): bool;

    public function customerDiscountPercentage(): float;

    public function requestedBrokerFee(): int;

    public function dateOfBirth(): DateTimeInterface;
}
