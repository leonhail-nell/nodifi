<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\MoneyTechCommercial;

use App\Enums\Quote\AssetType as QuoteAssetType;
use App\Enums\Quote\AssetTypeHeavyVehicle;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Quotes\Data\Input;
use App\Quotes\Enums\CreditHistory;
use App\Quotes\Institutions\MoneyTechCommercial\Enums\AssetType;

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
            $this->assessMinimumLend(),
            $this->assessLoanType(),
            $this->assessBankruptcy(),
            $this->assessCreditHistory(),
            $this->assessLiteDocLoans(),
            $this->assessNoDocLoans(),
            $this->assessFullDocLoans(),
            $this->assessAssetType(),
            $this->assessTertiaryAssets(),
            $this->assessTotalLoanAmount(),
            $this->assessTerm(),
            $this->assessLtv(),
            $this->assessCreditScore(),
            $this->assessDeposit(),
        ])->every(fn ($value) => $value === true);
    }

    public function assessMinimumLend(): bool
    {
        return $this->input->amountRequired >= 25_000;
    }

    public function assessLoanType(): bool
    {
        return $this->input->loanProduct?->isCommercialAsset() ?? false;
    }

    public function assessBankruptcy(): bool
    {
        return ! $this->input->wasPreviouslyBankrupt();
    }

    public function assessCreditHistory(): bool
    {
        return $this->input->creditHistory === CreditHistory::NoInfringements->value;
    }

    public function assessLiteDocLoans(): bool
    {
        if ($this->incomeVerificationMethod?->isLiteDocumentation()) {
            return $this->liteDocRules();
        }

        return true;
    }

    public function assessNoDocLoans(): bool
    {
        if ($this->incomeVerificationMethod?->isSelfDeclaration()) {
            return $this->noDocRules();
        }

        return true;
    }

    public function assessFullDocLoans(): bool
    {
        if ($this->incomeVerificationMethod?->isFullDocumentation()) {
            return $this->fullDocRules();
        }

        return true;
    }

    public function assessAssetType(): bool
    {
        return ! is_null($this->calc->assetType());
    }

    public function assessTertiaryAssets(): bool
    {
        if ($this->calc->isTertiary()) {
            return $this->input->vehicleCondition?->isNew() ?? false;
        }

        return true;
    }

    public function assessTotalLoanAmount(): bool
    {
        return $this->input->amountRequired <= 2_000_000;
    }

    public function assessTerm(): bool
    {
        return $this->calc->adjustedAcceptableTerm() >= 12;
    }

    public function assessLtv(): bool
    {
        if ($this->input->assetType === QuoteAssetType::MotorVehicle->value) {
            return $this->calc->ltvOffRetail() <= (self::MAXIMUM_ALLOWABLE_LTV / 100);
        }

        return true;
    }

    public function assessCreditScore(): bool
    {
        return empty($this->input->creditScoreRange)
            || $this->input->creditScoreRange >= $this->calc->minimumCreditScore();
    }

    public function assessDeposit(): bool
    {
        if ($this->calc->isDepositRequired()) {
            return $this->calc->depositPercentage() >= 20;
        }

        return true;
    }

    private function liteDocRules(): bool
    {
        return collect([
            $this->abnLiteDocRules(),
            $this->loanAmountDocRules(),
            $this->gstDocRules(),
            $this->homeOwnershipLiteDocRules(),
            $this->depositDocRules(),
        ])->every(fn ($value) => $value === true);
    }

    private function abnLiteDocRules(): bool
    {
        return $this->input->abnRegisteredTerm >= 0;
    }

    private function homeOwnershipLiteDocRules(): bool
    {
        if ($this->input->amountRequired > 250_000) {
            return $this->input->isPropertyOwner();
        }

        return true;
    }

    private function noDocRules(): bool
    {
        return collect([
            $this->assetTypeNoDocRules(),
            $this->gstNoDocRules(),
            $this->loanAmountNoDocRules(),
            $this->saleTypeNoDocRules(),
        ])->every(fn ($value) => $value === true);
    }

    private function assetTypeNoDocRules(): bool
    {
        return $this->calc->assetType() === AssetType::Tertiary
            || $this->input->subAssetType === AssetTypeHeavyVehicle::PrimeMover->value
            || $this->input->subAssetType === AssetTypeHeavyVehicle::TrailerTruck->value
                ? false : true;
    }

    private function gstNoDocRules(): bool
    {
        return $this->input->gstRegisteredTerm >= 2;
    }

    private function loanAmountNoDocRules(): bool
    {
        if ($this->calc->isSecondary() && $this->input->amountRequired > 200_000) {
            return false;
        }

        return $this->input->amountRequired < 250_000;
    }

    private function saleTypeNoDocRules(): bool
    {
        return ! $this->input->vendorType?->isRefinance();
    }

    private function fullDocRules(): bool
    {
        return collect([
            $this->abnFullDocRules(),
            $this->loanAmountDocRules(),
            $this->gstDocRules(),
            $this->depositDocRules(),
        ])->every(fn ($value) => $value === true);
    }

    private function abnFullDocRules(): bool
    {
        return $this->input->abnRegisteredTerm >= 2;
    }

    private function loanAmountDocRules(): bool
    {
        return $this->input->amountRequired < Definitions::FULL_DOC_RULE_MAXIMUM_LOAN_AMOUNT;
    }

    private function gstDocRules(): bool
    {
        return $this->input->gstRegisteredTerm > 0;
    }

    private function depositDocRules(): bool
    {
        if ($this->input->isPropertyOwner()) {
            return true;
        }

        if ($this->input->gstRegisteredTerm >= 2) {
            return true;
        }

        return $this->calc->depositPercentage() >= 20;
    }
}
