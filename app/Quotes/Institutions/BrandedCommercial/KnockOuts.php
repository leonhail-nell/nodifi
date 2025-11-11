<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedCommercial;

use App\Enums\LoanTerm;
use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeLeisure;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\SaleType;
use App\Quotes\Data\Input;
use App\Quotes\Enums\CreditHistory;
use App\Quotes\Institutions\BrandedCommercial\Enums\EquifaxScoreRange;

class KnockOuts implements Definitions
{
    protected ?IncomeVerificationMethod $incomeVerificationMethod;

    public function __construct(protected Input $input, protected Calculations $calc)
    {
        $this->incomeVerificationMethod = IncomeVerificationMethod::tryFrom($this->input->businessIncomeVerificationMethod);
    }

    public function proceed(): bool
    {
        return collect([
            $this->assessTerm(),
            $this->assessAssetType(),
            $this->assessCommercialOnly(),
            $this->assessRateNotApplicable(),
            $this->assessMaxLoanSize(),
            $this->assessRefinance(),
            $this->assessLtv(),
            $this->assessAssetAge(),
            $this->assessPrivateSale(),
            $this->assessDeposit(),
            $this->assessNoDoc(),
            $this->assessLiteDoc(),
            $this->assessFullDoc(),
            $this->assessCreditScore(),
            $this->assessTierFourUsedAssets(),
        ])->every(fn ($value) => $value === true);
    }

    public function assessTerm(): bool
    {
        return $this->calc->actualTerm() >= LoanTerm::TERM_12_MONTHS->value;
    }

    public function assessAssetType(): bool
    {
        return in_array($this->input->subAssetType, [
            AssetTypeLeisure::MotorbikeRoadRegistered->value,
            AssetTypeLeisure::Caravan->value,
            AssetTypeLeisure::CamperTrailer->value,
        ]) || $this->input->assetType === AssetType::MotorVehicle->value;
    }

    public function assessCommercialOnly(): bool
    {
        return $this->input->loanProduct?->isCommercialAsset() ?: false;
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

    public function assessPrivateSale(): bool
    {
        if ($this->input->subAssetType === AssetTypeLeisure::MotorbikeRoadRegistered->value) {
            return $this->input->vendorType?->isDealer() ?: false;
        }

        return true;
    }

    public function assessDeposit(): bool
    {
        if ($this->input->wasPreviouslyBankrupt()) {
            return $this->calc->depositPercentage() >= 20;
        }

        return true;
    }

    public function assessNoDoc(): bool
    {
        if ($this->incomeVerificationMethod?->isSelfDeclaration()) {
            return collect([
                $this->noDocAbnRule(),
                $this->noDocGstRule(),
                $this->noDocDepositRule(),
                $this->noDocLoanAmountRule(),
                $this->noDocCreditScoreRule(),
                $this->noDocMotorVehicleOnlyRule(),
                $this->noDocMustBePrimeRule(),
            ])->doesntContain(false);
        }

        return true;
    }

    public function assessLiteDoc(): bool
    {
        if ($this->incomeVerificationMethod?->isLiteDocumentation()) {
            return collect([
                $this->liteDocDepositRule(),
                $this->liteDocCreditScoreRule(),
                $this->liteDocAbnRule(),
                $this->liteDocLoanAmountRule(),
                $this->liteDocBrankruptRule(),
            ])->doesntContain(false);
        }

        return true;
    }

    public function assessFullDoc(): bool
    {
        if ($this->incomeVerificationMethod?->isFullDocumentation()) {
            return $this->input->abnRegisteredTerm >= 1;
        }

        return true;
    }

    public function assessCreditScore(): bool
    {
        return empty($this->input->creditScoreRange) || $this->input->creditScoreRange >= 400;
    }

    public function assessTierFourUsedAssets(): bool
    {
        return $this->input->vehicleCondition?->isNew() ||
        $this->calc->equifaxScoreRange() !== EquifaxScoreRange::TierFour ||
        $this->calc->riskGrade()->isPlus();
    }

    private function noDocAbnRule(): bool
    {
        return $this->input->abnRegisteredTerm >= 2;
    }

    private function noDocGstRule(): bool
    {
        return $this->input->gstRegisteredTerm >= 2;
    }

    private function noDocDepositRule(): bool
    {
        if ($this->input->isPropertyOwner()) {
            return true;
        }

        return $this->calc->depositPercentage() > 10;
    }

    private function noDocLoanAmountRule(): bool
    {
        return $this->calc->naf() <= $this->calc::MAXIMUM_LOAN_SIZE_NO_DOCUMENTATION;
    }

    private function noDocCreditScoreRule(): bool
    {
        return empty($this->input->creditScoreRange) || $this->input->creditScoreRange >= 700;
    }

    private function noDocMotorVehicleOnlyRule(): bool
    {
        return $this->input->assetType === AssetType::MotorVehicle->value;
    }

    private function noDocMustBePrimeRule(): bool
    {
        return $this->calc->riskGrade()->isPrime();
    }

    private function liteDocDepositRule(): bool
    {
        return match (true) {
            $this->input->abnRegisteredTerm >= 1 => true,
            empty($this->input->creditScoreRange) || $this->input->creditScoreRange > 600 => true,
            $this->input->creditScoreRange < 600 => $this->calc->depositPercentage() >= 20,
            default => true,
        };
    }

    private function liteDocCreditScoreRule(): bool
    {
        return empty($this->input->creditScoreRange) || $this->input->creditScoreRange >= 500;
    }

    private function liteDocAbnRule(): bool
    {
        return $this->input->abnRegisteredTerm > 0;
    }

    private function liteDocLoanAmountRule(): bool
    {
        if ($this->input->abnRegisteredTerm < 1) {
            return $this->calc->naf() <= $this->calc::MAXIMUM_LOAN_SIZE_LITE_DOCUMENTATION;
        }

        return $this->noDocLoanAmountRule();
    }

    private function liteDocBrankruptRule(): bool
    {
        return $this->input->wasPreviouslyBankrupt() || $this->input->creditHistory === CreditHistory::NoInfringements->value;
    }
}
