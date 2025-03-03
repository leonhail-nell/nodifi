<?php

namespace App\Quotes\Institutions\MetroConsumer;

class KnockOut
{
    protected $term = false;

    protected $creditHistory = false;

    protected $employment = false;

    protected $ltv = false;

    protected $asset = false;

    protected $productType = false;

    protected $bankrupt = false;

    protected $negativeEquity = false;

    protected $minLoanSize = false;

    protected $saleAndBuyBack = false;

    protected $clientAge = false;

    protected $creditScore = false;

    protected $maxLoanSize = false;

    public function proceed()
    {
        if ($this->term && $this->creditHistory && $this->employment
            && $this->ltv && $this->asset && $this->productType && $this->bankrupt
            && $this->negativeEquity && $this->minLoanSize && $this->saleAndBuyBack && $this->clientAge
            && $this->creditScore && $this->maxLoanSize) {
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
            'asset' => $this->asset ? 'Pass' : 'Fail',
            'productType' => $this->productType ? 'Pass' : 'Fail',
            'bankrupt' => $this->bankrupt ? 'Pass' : 'Fail',
            'negativeEquity' => $this->negativeEquity ? 'Pass' : 'Fail',
            'minLoanSize' => $this->minLoanSize ? 'Pass' : 'Fail',
            'saleAndBuyBack' => $this->saleAndBuyBack ? 'Pass' : 'Fail',
            'clientAge' => $this->clientAge ? 'Pass' : 'Fail',
            'creditScore' => $this->creditScore ? 'Pass' : 'Fail',
            'maxLoanSize' => $this->maxLoanSize ? 'Pass' : 'Fail',
        ];
    }

    public function assessTerm($actualTerm)
    {
        $this->term = $actualTerm > 0;
    }

    public function assessCreditHistory($creditHistory)
    {
        $this->creditHistory = ($creditHistory != 'Unpaid Infringements');
    }

    public function assessEmployment($employmentType, $employmentTerm)
    {
        $this->employment = ! ($employmentType == 'Casual' && $employmentTerm > 0 && $employmentTerm < 12);
    }

    public function assessLTV($ltv, $maxLtv)
    {
        $this->ltv = ($ltv <= $maxLtv);
    }

    public function assessAssetType($asset)
    {
        $this->asset = ($asset == 'Motor Vehicle');
    }

    public function assessLoanType($productType)
    {
        $this->productType = ($productType == 'Consumer Asset');
    }

    public function assessBankrupt($bankrupt)
    {
        $this->bankrupt = ($bankrupt == 'No');
    }

    public function assessNegativeEquity($negativeEquity)
    {
        $this->negativeEquity = ! (($negativeEquity * 100) > 110);
    }

    public function assessMinLoanSize($naf)
    {
        $this->minLoanSize = ($naf >= 5000);
    }

    public function assessSaleAndBuyBack($saleAndBuyBack)
    {
        $this->saleAndBuyBack = ($saleAndBuyBack != 'Sale & Buy Back');
    }

    public function assessClientAge($clientAge)
    {
        $this->clientAge = ($clientAge > 18);
    }

    public function assessCreditCutOff($creditScore)
    {
        $this->creditScore = ! ($creditScore < 500 && $creditScore > 0);
    }

    public function assessMaxLoanSize($naf, $maxLend)
    {
        $this->maxLoanSize = ($naf < $maxLend);
    }
}
