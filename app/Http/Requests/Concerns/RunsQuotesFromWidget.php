<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use App\Enums\Widget\AssetType;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use App\User;
use DateTimeInterface;
use Illuminate\Support\Facades\Date;

/**
 * @mixin \Illuminate\Http\Request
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

    public function loanProduct(): LoanProduct
    {
        // The widget will always quote for consumer asset. It doesn't do commercial.
        return LoanProduct::consumerAsset();
    }

    public function amountRequired(): int
    {
        return $this->integer('amount_required');
    }

    public function balloonRequested(): int
    {
        return $this->integer('balloon_requested');
    }

    public function termRequestedInMonths(): int
    {
        return $this->integer('term_requested') * 12;
    }

    public function assetType(): AssetType
    {
        return AssetType::from($this->input('asset_type'));
    }

    public function assetCondition(): Condition
    {
        return Condition::from($this->input('asset_condition'));
    }

    public function assetYear(): int
    {
        return $this->integer('asset_year');
    }

    public function saleType(): SaleType
    {
        return SaleType::from($this->input('sale_type'));
    }

    public function residentialStatus(): ResidentialSituation
    {
        return ResidentialSituation::from($this->input('residential_status'));
    }

    public function residentialMoveInDate(): DateTimeInterface
    {
        return Date::parse($this->input('residential_move_in_date'));
    }

    public function employmentStatus(): EmploymentJobStatus
    {
        return EmploymentJobStatus::from($this->input('employment_status'));
    }

    public function employmentStartDate(): DateTimeInterface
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

    public function dateOfBirth(): DateTimeInterface
    {
        return Date::parse($this->input('date_of_birth'));
    }
}
