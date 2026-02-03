<?php

namespace App\Quotes\Institutions\AlexBank;

use App\Quotes\Data\Input;

class KnockOut implements Definitions
{
    protected $assetAge = false;

    protected $loanProduct = false;

    protected $ltv = false;

    protected $assetClass = false;

    protected $minLoanSize = false;

    protected $maxLoanSize = false;

    protected $creditScore = false;

    protected $dealer = false;

    protected $employment = false;

    protected $previousBankrupt = false;

    public function __construct(
        protected Input $input,
        protected Calculations $calc,
    ) {}

    public function proceed()
    {
        if ($this->assetAge && $this->loanProduct && $this->ltv
            && $this->assetClass && $this->minLoanSize && $this->maxLoanSize && $this->minLoanSize
            && $this->creditScore && $this->dealer && $this->employment
            && $this->creditScore && $this->dealer && $this->employment && $this->previousBankrupt) {
            return true;
        }

        return false;
    }

    public function summary()
    {
        return [
            'assetAge' => $this->assetAge ? 'Pass' : 'Fail',
            'loanProduct' => $this->loanProduct ? 'Pass' : 'Fail',
            'ltv' => $this->ltv ? 'Pass' : 'Fail',
            'assetClass' => $this->assetClass ? 'Pass' : 'Fail',
            'minLoanSize' => $this->minLoanSize ? 'Pass' : 'Fail',
            'maxLoanSize' => $this->maxLoanSize ? 'Pass' : 'Fail',
            'creditScore' => $this->creditScore ? 'Pass' : 'Fail',
            'dealer' => $this->dealer ? 'Pass' : 'Fail',
            'employment' => $this->employment ? 'Pass' : 'Fail',
            'previousBankrupt' => $this->previousBankrupt ? 'Pass' : 'Fail',
        ];
    }

    public function assessAssetAge($actualTerm)
    {
        $this->assetAge = $actualTerm != 0;
    }

    public function assessLoanUsage($loanProduct)
    {
        $this->loanProduct = $loanProduct == 'Consumer Asset';
    }

    public function assessLTV($ltvApplicable, $maxAllowableLTV)
    {
        $this->ltv = $ltvApplicable <= $maxAllowableLTV;
    }

    public function assessAssetClass($assetType, $subAssetType)
    {
        $this->assetClass = ($assetType == 'Motor Vehicle' || in_array($subAssetType, ['Caravan', 'Motorhome', 'Camper Trailer']));
    }

    public function assessMinLoanSize($nafBeforeFees)
    {
        $this->minLoanSize = $nafBeforeFees >= 2100;
    }

    public function assessMaxLoanSize()
    {
        $this->maxLoanSize = $this->calc->getNAF() <= $this->maxLoanSize();
    }

    public function assessCreditScore($creditScore)
    {
        $this->creditScore = ($creditScore > 600 || $creditScore == 0);
    }

    public function assessDealerOnly($vendorType)
    {
        $this->dealer = $vendorType == 'Dealer';
    }

    public function assessEmployment($currentEmploymentTerm, $employmentType)
    {
        $this->employment = ($this->employmentRequirements($currentEmploymentTerm, $employmentType) == 'Pass');
    }

    public function employmentRequirements($currentEmploymentTerm, $employmentType)
    {
        // Full Time: Min 3 months
        $rule1 = ($currentEmploymentTerm > 0 && $currentEmploymentTerm < 3) ? 'Fail' : 'Pass';

        // Part Time: Min 3 months
        $rule2 = ($currentEmploymentTerm > 0 && $currentEmploymentTerm < 3) ? 'Fail' : 'Pass';

        // Casual: Min 6 months
        $rule3 = ($currentEmploymentTerm > 0 && $currentEmploymentTerm < 6) ? 'Fail' : 'Pass';

        // Self Employed: Must be min 12m
        $rule4 = ($currentEmploymentTerm > 0 && $currentEmploymentTerm < 12) ? 'Fail' : 'Pass';

        switch ($employmentType) {
            case 'Self Employed - Sole Trader':
            case 'Self Employed - Company':
                return $rule4;

            case 'Casual':
                return $rule3;

            case 'Part Time':
                return $rule2;

            default:
                return $rule1;
        }
    }

    public function assessBankrupt($previousBankrupt)
    {
        $this->previousBankrupt = $previousBankrupt !== 'Yes';
    }

    private function maxLoanSize(): float
    {
        if ($this->input->isLivingWithOthers()) {
            return $this->input->isPropertyOwner() ? self::MAXIMUM_LOAN_SIZE_DEFAULT : self::MAXIMUM_LOAN_SIZE_NON_PROPERTY_OWNER;
        } else {
            return self::MAXIMUM_LOAN_SIZE_DEFAULT;
        }
    }
}
