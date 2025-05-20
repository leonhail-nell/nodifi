<?php

namespace App\Quotes\Institutions\SelfcoLeasing;

class KnockOuts implements Definitions
{
    protected $minimumLend = false;

    protected $loanType = false;

    protected $bankrupt = false;

    protected $ltv = false;

    protected $creditHistory = false;

    protected $creditScore = false;

    protected $acceptableTermKnockout = false;

    protected $nafBasedOnProfile = false;

    protected $assetTypeKnockout = false;

    protected $assetProfileKnockout = false;

    protected $assesNoDoc = false;

    public function proceed()
    {
        return $this->minimumLend && $this->loanType && $this->bankrupt && $this->ltv && $this->creditHistory && $this->creditScore && $this->acceptableTermKnockout && $this->nafBasedOnProfile && $this->assetTypeKnockout && $this->assetProfileKnockout && $this->assesNoDoc;
    }

    public function summary()
    {
        return [
            'minimumLend' => $this->minimumLend ? 'Pass' : 'Fail',
            'loanType' => $this->loanType ? 'Pass' : 'Fail',
            'bankrupt' => $this->bankrupt ? 'Pass' : 'Fail',
            'ltv' => $this->ltv ? 'Pass' : 'Fail',
            'creditHistory' => $this->creditHistory ? 'Pass' : 'Fail',
            'creditScore' => $this->creditScore ? 'Pass' : 'Fail',
            'acceptableTermKnockout' => $this->acceptableTermKnockout ? 'Pass' : 'Fail',
            'nafBasedOnProfile' => $this->nafBasedOnProfile ? 'Pass' : 'Fail',
            'assetTypeKnockout' => $this->assetTypeKnockout ? 'Pass' : 'Fail',
            'assetProfileKnockout' => $this->assetProfileKnockout ? 'Pass' : 'Fail',
            'noDoc' => $this->assesNoDoc ? 'Pass' : 'Fail',
        ];
    }

    public function assessMinimumLend($naf)
    {
        $this->minimumLend = ! ($naf < 10000);
    }

    public function assessLoanType($loanProduct)
    {
        $this->loanType = ($loanProduct == 'Commercial Asset');
    }

    public function assessBankrupt($previousBankrupt)
    {
        if (! empty($previousBankrupt)) {
            $this->bankrupt = ($previousBankrupt == 'No');
        } else {
            $this->bankrupt = true;
        }
    }

    public function assessLtv($assetType, $ltvOffRetail)
    {
        if ($assetType == 'Motor Vehicle') {
            $this->ltv = true;
        }
        $this->ltv = ($ltvOffRetail <= static::MAX_ALLOWABLE_LTV);
    }

    public function assessCreditHistory($creditHistory)
    {
        $this->creditHistory = ! ($creditHistory == 'Unpaid Infringements');
    }

    public function assessCreditScore(int $creditScore, float $naf): void
    {
        if ($naf > 150000) {
            $this->creditScore = ($creditScore === 0 || $creditScore >= 550);
        } else {
            $this->creditScore = ($creditScore === 0 || $creditScore >= 500);
        }
    }

    public function assessAcceptableTermKnockout($acceptableTerm)
    {
        $this->acceptableTermKnockout = ! ($acceptableTerm < 12);
    }

    public function assessNafBasedOnProfile($naf, $maxLend)
    {
        $this->nafBasedOnProfile = ! ($naf > $maxLend);
    }

    public function assesAssetTypeKnockout($assetCategory)
    {
        $this->assetTypeKnockout = ! ($assetCategory == 0);
    }

    public function assesProfileKnockout($tiers)
    {
        $sum = array_sum($tiers);
        $this->assetProfileKnockout = ! ($sum == 0);
    }

    public function assessNoDoc(string $incomeVerificationMethod, bool $isPropertyOwner): void
    {
        if ($incomeVerificationMethod === 'Self Declaration') {
            $this->assesNoDoc = $isPropertyOwner;
        } else {
            $this->assesNoDoc = true;
        }
    }
}
