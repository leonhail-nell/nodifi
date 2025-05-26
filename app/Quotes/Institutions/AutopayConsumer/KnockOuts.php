<?php

namespace App\Quotes\Institutions\AutopayConsumer;

use App\Nodifi\Enum\Values\SaleType;

class KnockOuts
{
    protected $minimumLend = false;

    protected $loanType = false;

    protected $bankrupt = false;

    protected $assetAge = false;

    protected $creditHistory = false;

    protected $creditScore = false;

    protected $totalLoanAmount = false;

    protected $ltv = false;

    protected $ageAndTier = false;

    protected $saleType = false;

    protected $asset = false;

    protected $employment = false;

    public function proceed()
    {
        return $this->minimumLend && $this->loanType && $this->bankrupt && $this->assetAge
            && $this->creditHistory && $this->creditScore && $this->totalLoanAmount
            && $this->ltv && $this->ageAndTier && $this->saleType && $this->asset && $this->employment;
    }

    public function summary()
    {
        return [
            'minimumLend' => $this->minimumLend ? 'Pass' : 'Fail',
            'loanType' => $this->loanType ? 'Pass' : 'Fail',
            'bankrupt' => $this->bankrupt ? 'Pass' : 'Fail',
            'assetAge' => $this->assetAge ? 'Pass' : 'Fail',
            'creditHistory' => $this->creditHistory ? 'Pass' : 'Fail',
            'creditScore' => $this->creditScore ? 'Pass' : 'Fail',
            'totalLoanAmount' => $this->totalLoanAmount ? 'Pass' : 'Fail',
            'ltv' => $this->ltv ? 'Pass' : 'Fail',
            'ageAndTier' => $this->ageAndTier ? 'Pass' : 'Fail',
            'saleType' => $this->saleType ? 'Pass' : 'Fail',
            'asset' => $this->asset ? 'Pass' : 'Fail',
            'employment' => $this->employment ? 'Pass' : 'Fail',
        ];
    }

    public function assessMinimumLend($naf)
    {
        $this->minimumLend = ! ($naf < 10000);
    }

    public function assessLoanType($loanProduct)
    {
        $this->loanType = ($loanProduct === 'Consumer Asset');
    }

    public function assessBankrupt($previousBankrupt)
    {
        if ($previousBankrupt === 'No') {
            $this->bankrupt = true;
        }
    }

    public function assessAgeOfAsset($actualTerm)
    {
        if ($actualTerm !== 0) {
            $this->assetAge = true;
        }
    }

    public function assessCreditHistory($creditHistory)
    {
        $this->creditHistory = true;

        if ($creditHistory !== 'No Infringements') {
            $this->creditHistory = false;
        }
    }

    public function assessCreditScore($creditScore)
    {
        $this->creditScore = ($creditScore >= 550 || $creditScore == 0);
    }

    public function assessTotalLoanAmount($naf, $maxLend)
    {
        $this->totalLoanAmount = ! ($naf > $maxLend);
    }

    public function assessLtv($ltvOffRetail, $maxAllowableLtv)
    {
        $this->ltv = ! ($ltvOffRetail > $maxAllowableLtv);
    }

    public function assessAgeAndTier($creditScore, $clientAge)
    {
        $this->ageAndTier = true;

        if ($creditScore >= 650 || $creditScore == 0) {
            $this->ageAndTier = true;
        } elseif ($creditScore < 650 && $clientAge < 25) {
            $this->ageAndTier = false;
        }
    }

    public function assessSaleType(?SaleType $vendorType)
    {
        $this->saleType = in_array($vendorType, [
            SaleType::dealer(),
            SaleType::refinance(),
        ]);
    }

    public function assessAcceptableAssets($assetType)
    {
        $this->asset = $assetType === 'Motor Vehicle';
    }

    public function assessEmployment($currentEmployment, $employmentType)
    {
        switch ($employmentType) {
            case 'Full Time':
                return $this->employment = $currentEmployment > 0 && $currentEmployment < 3 ? false : true;

            case 'Part Time':
                return $this->employment = $currentEmployment > 0 && $currentEmployment < 6 ? false : true;

            case 'Self Employed - Sole Trader':
            case 'Self Employed - Company':
                return $this->employment = $currentEmployment > 0 && $currentEmployment < 12 ? false : true;

            case 'Casual':
                return $this->employment;
        }
    }
}
