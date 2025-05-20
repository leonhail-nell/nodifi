<?php

namespace App\Quotes\Institutions\Dynamoney;

class KnockOuts
{
    protected $minimumLend = false;

    protected $loanType = false;

    protected $bankrupt = false;

    protected $lowDocLoans = false;

    protected $creditHistory = false;

    protected $creditScore = false;

    protected $assetTypeAndAgeKnockout = false;

    protected $totalLoanAmount = false;

    protected $ltv = false;

    protected $usedAssetKnockout = false;

    protected $fullDoc = false;

    protected $fullDocAbn = false;

    protected $assetPropertyOwner = false;

    public function proceed()
    {
        return $this->minimumLend && $this->loanType && $this->bankrupt && $this->lowDocLoans
            && $this->creditHistory && $this->creditScore && $this->assetTypeAndAgeKnockout && $this->totalLoanAmount
            && $this->ltv && $this->usedAssetKnockout && $this->fullDocAbn && $this->fullDoc && $this->assetPropertyOwner;
    }

    public function summary()
    {
        return [
            'minimumLend' => $this->minimumLend ? 'Pass' : 'Fail',
            'loanType' => $this->loanType ? 'Pass' : 'Fail',
            'bankrupt' => $this->bankrupt ? 'Pass' : 'Fail',
            'lowDocLoans' => $this->lowDocLoans ? 'Pass' : 'Fail',
            'creditHistory' => $this->creditHistory ? 'Pass' : 'Fail',
            'creditScore' => $this->creditScore ? 'Pass' : 'Fail',
            'assetTypeAndAgeKnockout' => $this->assetTypeAndAgeKnockout ? 'Pass' : 'Fail',
            'totalLoanAmount' => $this->totalLoanAmount ? 'Pass' : 'Fail',
            'ltv' => $this->ltv ? 'Pass' : 'Fail',
            'usedAssetKnockout' => $this->usedAssetKnockout ? 'Pass' : 'Fail',
            'fullDoc' => $this->fullDoc ? 'Pass' : 'Fail',
            'fullDocAbn' => $this->fullDocAbn ? 'Pass' : 'Fail',
            'assetPropertyOwner' => $this->assetPropertyOwner ? 'Pass' : 'Fail',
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

    public function assessLowDocLoans($inputs, $naf, $rateChartNumber, $depositPercentage, bool $isPropertyOwner)
    {
        if ($inputs['business_income_verification_method'] == 'Self Declaration') {
            $this->lowDocLoans = ! in_array(false, $this->getLowDocRulesSelfDec($inputs, $naf, $rateChartNumber, $depositPercentage, $isPropertyOwner));
        } elseif ($inputs['business_income_verification_method'] == 'Lite Documentation') {
            $this->lowDocLoans = ! in_array(false, $this->getLowDocRulesLiteDoc($inputs, $naf, $rateChartNumber, $depositPercentage, $isPropertyOwner));
        } else {
            $this->lowDocLoans = true;
        }
    }

    public function assessCreditHistory($creditHistory)
    {
        $this->creditHistory = ! ($creditHistory == 'Unpaid Infringements');
    }

    public function assessCreditScore($creditScore)
    {
        $this->creditScore = ($creditScore >= 450 || $creditScore == 0);
    }

    public function assesAssetTypeAgeKnockout($actualTerm)
    {
        $this->assetTypeAndAgeKnockout = ! ($actualTerm < 12);
    }

    public function assessTotalLoanAmount($naf, $maxNafFullDoc)
    {
        $this->totalLoanAmount = ! ($naf > $maxNafFullDoc);
    }

    public function assessLtv($ltvOffRetail, $maxAllowableLtv)
    {
        $this->ltv = ! ($ltvOffRetail > $maxAllowableLtv);
    }

    public function assessUsedAssetKnockout($subAssetType, $vehicleCondition)
    {
        if ($result = ($subAssetType != 'Office Equipment - Copiers, Printers, etc'
            && $subAssetType != 'Solar Equipment'
            && $subAssetType != 'Computer Hardware')) {
            $this->usedAssetKnockout = $result;
        } else {
            $this->usedAssetKnockout = ($vehicleCondition != 'Used');
        }
    }

    public function assessFullDocABN($businessIncomeVerificationMethod, $abn, $gst, $assetType)
    {
        if ($businessIncomeVerificationMethod == 'Full Documentation') {
            if ($assetType == 'Motor Vehicle') {
                if ($gst >= 1 || ($abn >= 2 && $gst >= 0.08)) {
                    $this->fullDocAbn = true;
                }
            } else {
                $this->fullDocAbn = ($gst >= 1);
            }
        } else {
            $this->fullDocAbn = true;
        }
    }

    public function assessAssetAndPropertyOwner($assetType, bool $isPropertyOwner)
    {
        if ($assetType == 'Agricultural Machinery') {
            $this->assetPropertyOwner = $isPropertyOwner;
        } else {
            $this->assetPropertyOwner = true;
        }
    }

    public function assessFullDoc(string $businessIncomeVerificationMethod, int $creditScore, float $depositPercentage): void
    {
        if ($businessIncomeVerificationMethod === 'Full Documentation' && ($creditScore > 0 && $creditScore < 500)) {
            $this->fullDoc = ($depositPercentage >= 0.20);
        } else {
            $this->fullDoc = true;
        }
    }

    private function getLowDocRulesSelfDec($inputs, $naf, $rateChartNumber, $depositPercentage, bool $isPropertyOwner)
    {
        $lowDoc = [];

        $lowDoc['Max NAF Non Motor Vehicle Non Property'] = true;

        if ($rateChartNumber != 5 && $isPropertyOwner === false) {
            $lowDoc['Max NAF Non Motor Vehicle Non Property'] = (($rateChartNumber != 1 && $naf <= 150000) || ($rateChartNumber == 1 && $naf <= 150000));
        }

        $lowDoc['Max NAF Non Motor Vehicle Property'] = true;

        if ($rateChartNumber != 5 && $isPropertyOwner === true) {
            if ($rateChartNumber != 1 && $naf <= 200000) {
                $lowDoc['Max NAF Non Motor Vehicle Property'] = true;
            } else {
                if ($rateChartNumber == 1 && $naf <= 250000) {
                    $lowDoc['Max NAF Non Motor Vehicle Property'] = true;
                } else {
                    $lowDoc['Max NAF Non Motor Vehicle Property'] = false;
                }
            }
        }

        $lowDoc['Max NAF Motor Vehicle 180k Property Owner'] = true;

        if ($rateChartNumber == 5 && $isPropertyOwner === true) {
            $lowDoc['Max NAF Motor Vehicle 180k Property Owner'] = ($naf <= 180000);
        }

        $lowDoc['Max NAF Motor Vehicle 150k Non Property Owner'] = true;

        if ($rateChartNumber == 5 && $isPropertyOwner === false) {
            $lowDoc['Max NAF Motor Vehicle 150k Non Property Owner'] = ($naf <= 150000);
        }

        $lowDoc['ABN and GST over 2 years'] = ($inputs['abn_registered_term'] >= 2 && $inputs['gst_registered_term'] >= 2);

        if ($isPropertyOwner === false) {
            $lowDoc['Non property owner requires 20% deposit'] = ($depositPercentage >= 0.20);
        } else {
            $lowDoc['Non property owner requires 20% deposit'] = true;
        }

        $lowDoc['Credit Score'] = ($inputs['credit_score_range'] == 0 || $inputs['credit_score_range'] >= 550);

        return $lowDoc;
    }

    private function getLowDocRulesLiteDoc($inputs, $naf, $rateChartNumber, $depositPercentage, bool $isPropertyOwner)
    {
        $lowDoc = [];

        $lowDoc['Max NAF Non Motor Vehicle Non Property'] = true;

        if ($rateChartNumber != 5 && $isPropertyOwner === false) {
            $lowDoc['Max NAF Non Motor Vehicle Non Property'] = ($naf <= 150000);
        }

        $lowDoc['Max NAF Non Motor Vehicle Property'] = true;

        if ($rateChartNumber != 5 && $isPropertyOwner === true) {
            if ($rateChartNumber == 1 && $naf <= 500000) {
                $lowDoc['Max NAF Non Motor Vehicle Property'] = true;
            } elseif ($rateChartNumber == 2 && $naf <= 300000) {
                $lowDoc['Max NAF Non Motor Vehicle Property'] = true;
            } elseif ($rateChartNumber == 3) {
                $lowDoc['Max NAF Non Motor Vehicle Property'] = ($naf <= 250000);
            }
        }

        $lowDoc['Max NAF Motor Vehicle 180k Property Owner'] = true;

        if ($rateChartNumber == 5 && $isPropertyOwner === true) {
            $lowDoc['Max NAF Motor Vehicle 180k Property Owner'] = ($naf <= 180000);
        }

        $lowDoc['Max NAF Motor Vehicle 150k Non Property Owner'] = true;

        if ($rateChartNumber == 5 && $isPropertyOwner === false) {
            $lowDoc['Max NAF Motor Vehicle 150k Non Property Owner'] = ($naf <= 150000);
        }

        $lowDoc['ABN and GST over 2 years'] = ($inputs['gst_registered_term'] >= 1 || ($inputs['abn_registered_term'] >= 2 && $inputs['gst_registered_term'] >= 0.08));

        $lowDoc['Non property owner requires 20% deposit'] = true;

        if ($rateChartNumber == 5) {
            if ($isPropertyOwner === false && $inputs['credit_score_range'] < 600) {
                $lowDoc['Non property owner requires 20% deposit'] = ($depositPercentage >= 0.20);
            }
        }

        $lowDoc['20% deposit'] = true;

        if ($inputs['credit_score_range'] > 0 && $inputs['credit_score_range'] < 500) {
            $lowDoc['20% deposit'] = ($depositPercentage >= 0.20);
        }

        $lowDoc['Max amount of $250k'] = true;

        if ($inputs['gst_registered_term'] < 1) {
            $lowDoc['Max amount of $250k'] = ($naf > 250000);
        }

        return $lowDoc;
    }
}
