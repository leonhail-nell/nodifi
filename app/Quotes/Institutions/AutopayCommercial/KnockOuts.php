<?php

namespace App\Quotes\Institutions\AutopayCommercial;

use App\Quotes\Data\Input;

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

    protected $fullLiteDoc = false;

    protected $selfDeclaration = false;

    public function __construct(protected Input $input, protected Calculations $calc) {}

    public function proceed()
    {
        return $this->minimumLend && $this->loanType && $this->bankrupt && $this->assetAge
            && $this->creditHistory && $this->creditScore && $this->totalLoanAmount
            && $this->ltv && $this->ageAndTier && $this->saleType && $this->asset && $this->fullLiteDoc
            && $this->selfDeclaration;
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
            'fullLiteDoc' => $this->fullLiteDoc ? 'Pass' : 'Fail',
            'selfDeclaration' => $this->selfDeclaration ? 'Pass' : 'Fail',
        ];
    }

    public function assessMinimumLend($naf)
    {
        $this->minimumLend = ! ($naf < 10000);
    }

    public function assessLoanType($loanProduct)
    {
        $this->loanType = ($loanProduct === 'Commercial Asset');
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

        if ($creditHistory != 'No Infringements') {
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

    public function assessSaleType(): void
    {
        if ($this->input->vendorType?->isPrivateSale()) {
            $this->saleType = ($this->calc->getActualAgeEOT() <= 15
                && $this->calc->getNafBeforeFees() <= 75_000
                && $this->calc->getLtvOffRetail() <= 120);

            return;
        }

        $this->saleType = true;
    }

    public function assessAcceptableAssets($assetType)
    {
        $this->asset = $assetType === 'Motor Vehicle';
    }

    public function assessFullLiteDoc($incomeVerification, $abnRegistered)
    {
        $this->fullLiteDoc = true;

        if ($incomeVerification !== 'Self Declaration') {
            $this->fullLiteDoc = $abnRegistered >= 0.25;
        }
    }

    public function assessSelfDeclaration($isSelfDeclaration, $incomeVerification)
    {
        $this->selfDeclaration = true;

        if ($incomeVerification === 'Self Declaration') {
            $this->selfDeclaration = $isSelfDeclaration;
        }
    }
}
