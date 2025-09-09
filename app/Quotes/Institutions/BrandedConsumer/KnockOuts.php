<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedConsumer;

use App\Enums\LoanTerm;
use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeLeisure;
use App\Nodifi\Enum\Values\SaleType;
use App\Quotes\Data\Input;
use App\Quotes\Enums\EmploymentType;

class KnockOuts implements Definitions
{
    public function __construct(protected Input $input, protected Calculations $calc) {}

    public function proceed(): bool
    {
        return collect([
            $this->assessTerm(),
            $this->assessAssetType(),
            $this->assessConsumerOnly(),
            $this->assessRateNotApplicable(),
            $this->assessMaxLoanSize(),
            $this->assessRefinance(),
            $this->assessLtv(),
            $this->assessAssetAge(),
            $this->assessDeposit(),
            $this->assessCreditScore(),
        ])->every(fn ($value) => $value === true);
    }

    public function assessTerm(): bool
    {
        return $this->calc->actualTerm() >= LoanTerm::TERM_12_MONTHS->value;
    }

    public function assessEmployment(): bool
    {
        if ($this->input->termCurrentEmployment === 0) {
            return true;
        }

        return $this->input->employmentType === EmploymentType::Casual->value && $this->input->termCurrentEmployment >= 3;
    }

    public function assessAssetType(): bool
    {
        return in_array($this->input->subAssetType, [
            AssetTypeLeisure::MotorbikeRoadRegistered->value,
            AssetTypeLeisure::MotorHome->value,
            AssetTypeLeisure::Caravan->value,
            AssetTypeLeisure::CamperTrailer->value,
        ]) || $this->input->assetType === AssetType::MotorVehicle->value;
    }

    public function assessConsumerOnly(): bool
    {
        return $this->input->loanProduct?->isConsumerAsset() ?: false;
    }

    public function assessRateNotApplicable(): bool
    {
        return $this->calc->cardedRate() !== 0.0;
    }

    public function assessMaxLoanSize(): bool
    {
        return $this->calc->naf() <= $this->calc->maximumLoanSize();
    }

    public function assessRefinance(): bool
    {
        return ! in_array($this->input->vendorType, [
            SaleType::refinance(),
            SaleType::saleBuyback(),
        ]);
    }

    public function assessLtv(): bool
    {
        if ($this->calc->retailGlassesValue() === 0.0) {
            return true;
        }

        return $this->calc->ltv() <= $this->calc::MAXIMUM_ALLOWABLE_LTV;
    }

    public function assessAssetAge(): bool
    {
        return $this->input->securityAge() <= 13;
    }

    public function assessDeposit(): bool
    {
        if ($this->input->wasPreviouslyBankrupt()) {
            return $this->calc->depositPercentage() >= 20;
        }

        return true;
    }

    public function assessCreditScore(): bool
    {
        return empty($this->input->creditScoreRange) || $this->input->creditScoreRange >= 500;
    }
}
