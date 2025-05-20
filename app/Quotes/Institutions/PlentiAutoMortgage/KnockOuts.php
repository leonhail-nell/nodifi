<?php

namespace App\Quotes\Institutions\PlentiAutoMortgage;

class KnockOuts
{
    protected $term = false;

    protected $creditHistory = false;

    protected $employment = false;

    protected $ltvKnockout = false;

    protected $assetType = false;

    protected $brokerType = false;

    protected $maxLoanSize = false;

    protected $minLoanSize = false;

    protected $saleBuyBack = false;

    protected $tier3 = false;

    protected $tier = false;

    protected $clientAge = false;

    protected $consumerOnly = false;

    protected $negativeEquity = false;

    protected $creditScoreAndAsset = false;

    public function proceed()
    {
        if ($this->term && $this->creditHistory && $this->employment
            && $this->ltvKnockout && $this->assetType && $this->brokerType
            && $this->maxLoanSize && $this->minLoanSize && $this->saleBuyBack
            && $this->tier3 && $this->tier && $this->clientAge
            && $this->consumerOnly && $this->negativeEquity && $this->creditScoreAndAsset) {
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
            'ltvKnockout' => $this->ltvKnockout ? 'Pass' : 'Fail',
            'assetType' => $this->assetType ? 'Pass' : 'Fail',
            'brokerType' => $this->brokerType ? 'Pass' : 'Fail',
            'maxLoanSize' => $this->maxLoanSize ? 'Pass' : 'Fail',
            'minLoanSize' => $this->minLoanSize ? 'Pass' : 'Fail',
            'saleBuyBack' => $this->saleBuyBack ? 'Pass' : 'Fail',
            'tier3' => $this->tier3 ? 'Pass' : 'Fail',
            'tier' => $this->tier ? 'Pass' : 'Fail',
            'clientAge' => $this->clientAge ? 'Pass' : 'Fail',
            'consumerOnly' => $this->consumerOnly ? 'Pass' : 'Fail',
            'negativeEquity' => $this->negativeEquity ? 'Pass' : 'Fail',
            'creditScoreAndAsset' => $this->creditScoreAndAsset ? 'Pass' : 'Fail',
        ];
    }

    public function assessTerm($actualTerm)
    {
        $this->term = $actualTerm > 0;
    }

    public function assesscreditHistory($creditHistory)
    {
        $this->creditHistory = $creditHistory != 'Unpaid Infringements';
    }

    public function assessEmployment($employment)
    {
        $this->employment = $employment;
    }

    public function assessLTVKnockout($maxAllowableLTV, $ltv)
    {
        $this->ltvKnockout = $maxAllowableLTV >= $ltv;
    }

    public function assessAssetType($assetType, $subAssetType)
    {
        $assetGroup = [
            'Motor Vehicle',
            'Caravan',
            'Camper Trailer',
            'Motorhome',
            'Motorbike - Road Registered',
        ];

        $this->assetType = in_array($assetType, $assetGroup) || in_array($subAssetType, $assetGroup);
    }

    public function assessBrokerType(bool $assetBroker)
    {
        $this->brokerType = ($assetBroker === false);
    }

    public function assessMaxLoanSize($naf, $maxAllowableLend)
    {
        $this->maxLoanSize = ($naf <= $maxAllowableLend);
    }

    public function assessMinLoanSize($nafBeforeFees)
    {
        $this->minLoanSize = ($nafBeforeFees >= 5000);
    }

    public function assessSaleBuyBack($vendorType)
    {
        $this->saleBuyBack = ($vendorType != 'Sale & Buyback');
    }

    public function assessTier3($assetType, $tier)
    {
        $this->tier3 = ! ($assetType != 1 && $tier == 3);
    }

    public function assessTier($loanProduct, $applicableTier, $tier, $rateColumn)
    {
        $this->tier = ($loanProduct == 'Commercial Asset');

        $this->tier = (($applicableTier == 10) || ($tier == 3 && $rateColumn == 6)) ? false : true;
    }

    public function assessClientAge($clientAge)
    {
        $this->clientAge = $clientAge >= 21;
    }

    public function assessConsumerOnly($loanProduct)
    {
        $this->consumerOnly = ($loanProduct != 'Commercial Asset');
    }

    public function assessMaxNegativeEquity($negativeEquity)
    {
        $this->negativeEquity = ($negativeEquity < 5000);
    }

    public function assessCreditScoreAndAssetType($creditScore, $assetType)
    {
        $this->creditScoreAndAsset = ($creditScore > 1 && $creditScore < 600 && $assetType != 'Motor Vehicle') ? false : true;
    }
}
