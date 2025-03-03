<?php

namespace App\Quotes\Institutions\NowFinance;

class KnockOut
{
    protected $term = false;

    protected $creditHistory = false;

    protected $employment = false;

    protected $ltv = false;

    protected $assetType = false;

    protected $bankrupt = false;

    protected $loanProduct = false;

    protected $maxLoanSize = false;

    protected $minLoanSize = false;

    protected $vendorType = false;

    protected $creditScore = false;

    protected $ageEOT = false;

    protected $ageSOT = false;

    protected $minLoanTerm = false;

    public function proceed()
    {
        if ($this->term && $this->creditHistory && $this->employment && $this->ltv
            && $this->assetType && $this->bankrupt && $this->loanProduct && $this->maxLoanSize
            && $this->minLoanSize && $this->vendorType && $this->creditScore && $this->ageEOT
            && $this->ageSOT && $this->minLoanTerm) {
            return true;
        }

        return false;
    }

    public function summary()
    {
        return [
            'term' => $this->term ? 'Pass' : 'Fail',
            'creditHistory' => $this->creditHistory ? 'Pass' : 'Fail',
            'employment' => $this->employment ? 'Pass' : 'Fail',
            'ltv' => $this->ltv ? 'Pass' : 'Fail',
            'assetType' => $this->assetType ? 'Pass' : 'Fail',
            'bankrupt' => $this->bankrupt ? 'Pass' : 'Fail',
            'loanProduct' => $this->loanProduct ? 'Pass' : 'Fail',
            'maxLoanSize' => $this->maxLoanSize ? 'Pass' : 'Fail',
            'minLoanSize' => $this->minLoanSize ? 'Pass' : 'Fail',
            'vendorType' => $this->vendorType ? 'Pass' : 'Fail',
            'creditScore' => $this->creditScore ? 'Pass' : 'Fail',
            'ageEOT' => $this->ageEOT ? 'Pass' : 'Fail',
            'ageSOT' => $this->ageSOT ? 'Pass' : 'Fail',
            'minLoanTerm' => $this->minLoanTerm ? 'Pass' : 'Fail',
        ];
    }

    public function assessTerm($actualTerm)
    {
        $this->term = ($actualTerm > 0);
    }

    public function assessCreditHistory($creditHistory)
    {
        $this->creditHistory = ($creditHistory == 'No Infringements');
    }

    public function assessEmployment($currentEmploymentTerm, $employmentType)
    {
        $this->employment = ($this->employmentRequirements($currentEmploymentTerm, $employmentType) == 'Pass');
    }

    public function employmentRequirements($currentEmploymentTerm, $employmentType)
    {
        // Full Time: From Day 1
        $rule1 = 'Pass';

        // Part Time: From Day 1
        $rule2 = 'Pass';

        // Casual: Must be min 6m
        $rule3 = ($currentEmploymentTerm > 0 && $currentEmploymentTerm < 6) ? 'Fail' : 'Pass';

        // Self Employed: Must be min 24m
        $rule4 = ($currentEmploymentTerm > 0 && $currentEmploymentTerm < 24) ? 'Fail' : 'Pass';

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

    public function assessLTV($ltv, $maxLVR)
    {
        $this->ltv = ! ($ltv > $maxLVR);
    }

    public function assessType($assetType)
    {
        $this->assetType = ($assetType != 0);
    }

    public function assessBankrupt($bankrupt)
    {
        $this->bankrupt = ($bankrupt == 'No');
    }

    public function assessLoanProduct($loanProduct)
    {
        $this->loanProduct = ($loanProduct == 'Consumer Asset');
    }

    public function assessMaxLoanSize($naf, $maxLoanAmount)
    {
        $this->maxLoanSize = ($naf < $maxLoanAmount);
    }

    public function assessMinLoanSize($naf, $minLoanAmount)
    {
        $this->minLoanSize = ($naf > $minLoanAmount);
    }

    public function assessSaleBuyBack($vendorType)
    {
        $this->vendorType = ($vendorType != 'Sale & Buy Back');
    }

    public function assessCreditScore($creditScore)
    {
        $this->creditScore = empty($creditScore) || ! ($creditScore > 0 && $creditScore < 500);
    }

    public function assessAgeEOT($vehicleAgeEOT, $maxAgeEOT)
    {
        $this->ageEOT = ($vehicleAgeEOT < $maxAgeEOT);
    }

    public function assessAgeSOT($vehicleAge, $maxAgeSOT)
    {
        $this->ageSOT = ($vehicleAge < $maxAgeSOT);
    }

    public function assessMinLoanTerm($actualTerm, $naf)
    {
        $this->minLoanTerm = ! ($actualTerm < 24 && $naf < 5000);
    }
}
