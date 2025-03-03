<?php

namespace App\Quotes\Institutions\FinanceOneCommercial;

class KnockOuts
{
    protected $minimumLend = false;

    protected $commercialOnly = false;

    protected $maxLoanAmount = false;

    protected $startUpABN = false;

    protected $totalLoanAmount = false;

    protected $termKnockout = false;

    protected $ltvKnockout = false;

    protected $equipment = false;

    protected $saleBuyback = false;

    protected $selfDec = false;

    public function proceed()
    {
        if ($this->minimumLend && $this->commercialOnly && $this->maxLoanAmount
            && $this->startUpABN && $this->totalLoanAmount && $this->termKnockout
            && $this->ltvKnockout & $this->equipment & $this->saleBuyback & $this->selfDec) {
            return true;
        }

        return false;
    }

    public function summary()
    {
        return [
            'minimumLend' => $this->minimumLend ? 'Pass' : 'Fail',
            'commercialOnly' => $this->commercialOnly ? 'Pass' : 'Fail',
            'maxLoanAmount' => $this->maxLoanAmount ? 'Pass' : 'Fail',
            'startUpABN' => $this->startUpABN ? 'Pass' : 'Fail',
            'totalLoanAmount' => $this->totalLoanAmount ? 'Pass' : 'Fail',
            'termKnockout' => $this->termKnockout ? 'Pass' : 'Fail',
            'ltvKnockout' => $this->ltvKnockout ? 'Pass' : 'Fail',
            'equipment' => $this->equipment ? 'Pass' : 'Fail',
            'saleBuyback' => $this->saleBuyback ? 'Pass' : 'Fail',
            'selfDec' => $this->selfDec ? 'Pass' : 'Fail',
        ];
    }

    public function assessMinimumLend($getNaf)
    {
        $this->minimumLend = ($getNaf > 8000);
    }

    public function assessCommercialOnly($loanProduct)
    {
        $this->commercialOnly = ($loanProduct == 'Commercial Asset');
    }

    public function assessMaxLoanAmount($nafBeforeFees, $maxLoanAmount)
    {
        $this->maxLoanAmount = ($nafBeforeFees < $maxLoanAmount);
    }

    public function assessStartUpABN($abn, $depositPercentage, $isPlusProduct)
    {
        if ($isPlusProduct) {
            $this->startUpABN = $isPlusProduct;
        } else {
            $this->startUpABN = ($abn > 0.5 || $depositPercentage >= 10);
        }
    }

    public function assessTotalLoanAmount($naf, $maxLoanAmount, $isPlusProduct, $maxLoanPlus)
    {
        if ($isPlusProduct) {
            $this->totalLoanAmount = ($naf < $maxLoanPlus);
        } else {
            $this->totalLoanAmount = ($naf < $maxLoanAmount);
        }
    }

    public function assessTermKnockout($maxTermBasedOnAge)
    {
        $this->termKnockout = ($maxTermBasedOnAge > 0);
    }

    public function assessLTVKnockout($assetType, $ltvOffRetail, $maxAllowableLtv)
    {
        if ($assetType == 'Motor Vehicle' || $ltvOffRetail <= $maxAllowableLtv) {
            $this->ltvKnockout = true;
        } else {
            $this->ltvKnockout = false;
        }
    }

    public function assessEquipmentKnockout($subAssetType)
    {
        $this->equipment = ! (in_array($subAssetType, ['POS Systems', 'Office Equipment - Copiers, Printers, etc', 'Solar Equipment']));
    }

    public function assessSaleBuyBackKnockout($vendorType, $subAssetType)
    {
        $this->saleBuyback = ! ($vendorType == 'Sale & Buy Back' && in_array($subAssetType, ['POS Systems', 'Office Equipment - Copiers, Printers, etc', 'Solar Equipment']));
    }

    public function assessSelfDec($incomeVerification, $isPlusProduct, $incomeVerificationPlus)
    {
        if ($isPlusProduct) {
            $this->selfDec = $incomeVerificationPlus;
        } else {
            $this->selfDec = ($incomeVerification != 'Self Declaration');
        }
    }
}
