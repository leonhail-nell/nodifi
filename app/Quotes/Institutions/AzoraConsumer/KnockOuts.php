<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AzoraConsumer;

use App\Enums\Quote\AssetType;
use App\Quotes\Data\Input;
use App\Quotes\Enums\EmploymentType;

class KnockOuts implements Definitions
{
    public function __construct(protected Input $input, protected Calculations $calc) {}

    public function proceed(): bool
    {
        return collect([
            $this->assessMinimumLend(),
            $this->assessLoanType(),
            $this->assessBankrupt(),
            $this->assessAssetAge(),
            $this->assessMaxLoanAmount(),
            $this->assessLtv(),
            $this->assessEmployment(),
            $this->assessAgeOfBorrower(),
            $this->assessSaleType(),
            $this->assessAcceptableAssets(),
        ])->every(fn ($value) => $value === true);
    }

    public function assessMinimumLend(): bool
    {
        return $this->calc->naf >= static::MINIMUM_NAF;
    }

    public function assessLoanType(): bool
    {
        return $this->input->loanProduct?->isConsumerAsset() ?: false;
    }

    public function assessBankrupt(): bool
    {
        return ! $this->input->wasPreviouslyBankrupt();
    }

    public function assessAssetAge(): bool
    {
        return $this->calc->getActualTerm() > 0;
    }

    public function assessMaxLoanAmount(): bool
    {
        return $this->calc->naf <= $this->calc->getMaxLend();
    }

    public function assessLtv(): bool
    {
        return $this->calc->getLtvOffRetail() <= self::MAX_ALLOWABLE_LTV;
    }

    public function assessEmployment(): bool
    {
        if ($this->input->termCurrentEmployment === 0) {
            return true;
        }

        return match ($this->input->employmentType()) {
            EmploymentType::FullTime,
            EmploymentType::PartTime => $this->input->termCurrentEmployment >= 3,
            EmploymentType::Casual => $this->input->termCurrentEmployment >= 6,
            default => false
        };
    }

    public function assessAgeOfBorrower(): bool
    {
        return $this->input->applicantAge() >= static::MINIMUM_BORROWER_AGE;
    }

    public function assessSaleType(): bool
    {
        return true;
    }

    public function assessAcceptableAssets(): bool
    {
        return in_array(AssetType::tryFrom($this->input->assetType), [
            AssetType::MotorVehicle,
            AssetType::LeisureGoods,
        ]);
    }
}
