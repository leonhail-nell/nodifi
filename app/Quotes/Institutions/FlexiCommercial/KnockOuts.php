<?php

namespace App\Quotes\Institutions\FlexiCommercial;

class KnockOuts
{
    protected $minimumLend = false;

    protected $loanType = false;

    protected $privateSales = false;

    protected $bankrupt = false;

    protected $lowDocLoans = false;

    protected $creditHistory = false;

    protected $creditScore = false;

    protected $assetTypeKnockout = false;

    protected $secondaryTertiaryAssets = false;

    protected $totalLoanAmount = false;

    protected $termKnockout = false;

    protected $ltv = false;

    protected $gst = false;

    protected $motorVehicleMaxNaf = false;

    public function proceed()
    {
        return $this->minimumLend && $this->loanType && $this->privateSales && $this->bankrupt
            && $this->lowDocLoans && $this->creditHistory && $this->creditScore && $this->assetTypeKnockout
            && $this->secondaryTertiaryAssets && $this->totalLoanAmount && $this->termKnockout && $this->ltv
            && $this->gst && $this->motorVehicleMaxNaf;
    }

    public function summary()
    {
        return [
            'minimumLend' => $this->minimumLend ? 'Pass' : 'Fail',
            'loanType' => $this->loanType ? 'Pass' : 'Fail',
            'privateSales' => $this->privateSales ? 'Pass' : 'Fail',
            'bankrupt' => $this->bankrupt ? 'Pass' : 'Fail',
            'lowDocLoans' => $this->lowDocLoans ? 'Pass' : 'Fail',
            'creditHistory' => $this->creditHistory ? 'Pass' : 'Fail',
            'creditScore' => $this->creditScore ? 'Pass' : 'Fail',
            'assetTypeKnockout' => $this->assetTypeKnockout ? 'Pass' : 'Fail',
            'secondaryTertiaryAssets' => $this->secondaryTertiaryAssets ? 'Pass' : 'Fail',
            'totalLoanAmount' => $this->totalLoanAmount ? 'Pass' : 'Fail',
            'termKnockout' => $this->termKnockout ? 'Pass' : 'Fail',
            'ltv' => $this->ltv ? 'Pass' : 'Fail',
            'gst' => $this->gst ? 'Pass' : 'Fail',
            'motorVehicleMaxNaf' => $this->motorVehicleMaxNaf ? 'Pass' : 'Fail',
        ];
    }

    public function assessMinimumLend($amountRequired)
    {
        $this->minimumLend = ! ($amountRequired < 10000);
    }

    public function assessLoanType($loanProduct)
    {
        $this->loanType = ($loanProduct == 'Commercial Asset');
    }

    public function assessPrivateSales($rateChartNumber, $vendorType)
    {
        if ($rateChartNumber == 1 || $rateChartNumber == 4) {
            $this->privateSales = true;
        } else {
            $this->privateSales = ! ($vendorType != 'Dealer');
        }
    }

    public function assessBankrupt($previousBankrupt)
    {
        if (! empty($previousBankrupt)) {
            $this->bankrupt = ($previousBankrupt == 'No');
        } else {
            $this->bankrupt = true;
        }
    }

    public function assessLowDocLoans($inputs, $naf, $rateChartNumber, $depositPercentage)
    {
        $lowDocRequested = $this->getLowDocRequested($inputs['business_income_verification_method']);
        $lowDocRules = $this->getLowDocRules($inputs, $naf, $rateChartNumber, $depositPercentage);

        if ($lowDocRequested == 'Yes') {
            $this->lowDocLoans = ! in_array(false, $lowDocRules);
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
        $this->creditScore = ($creditScore == 0 || $creditScore >= 575);
    }

    public function assesAssetTypeKnockout($rateChartNumber)
    {
        $this->assetTypeKnockout = ! ($rateChartNumber == 0);
    }

    public function assesSecondaryTertiaryAssets($vehicleCondition, $rateChartNumber)
    {
        if ($rateChartNumber == 2 || $rateChartNumber == 3) {
            $this->secondaryTertiaryAssets = ($vehicleCondition == 'New');
        } else {
            $this->secondaryTertiaryAssets = true;
        }
    }

    public function assessTermKnockout($adjustedAcceptableTerm)
    {
        $this->termKnockout = ! ($adjustedAcceptableTerm < 12);
    }

    public function assessTotalLoanAmount($amountRequired)
    {
        $this->totalLoanAmount = ! ($amountRequired > 2500000);
    }

    public function assessLtv($assetType, $ltvOffRetail, $maxAllowableLtv)
    {
        if ($assetType == 'Motor Vehicle') {
            $this->ltv = true;
        }
        $this->ltv = ($ltvOffRetail <= $maxAllowableLtv);
    }

    public function assessGST($gstRegisteredTerm, $amountRequired, $rateChartNumber)
    {
        if ($amountRequired < 20000) {
            $this->gst = true;
        } elseif ($rateChartNumber == 3) {
            $this->gst = true;
        } else {
            $this->gst = ($gstRegisteredTerm >= 2);
        }
    }

    public function assessMotorVehicleMaxNaf($assetType, $amountRequired)
    {
        $this->motorVehicleMaxNaf = true;

        if ($assetType == 'Motor Vehicle') {
            if (! ($amountRequired <= 150000)) {
                $this->motorVehicleMaxNaf = false;
            }
        }
    }

    private function getLowDocRequested($incomeVerification)
    {
        return ($incomeVerification == 'Full Documentation') ? 'No' : 'Yes';
    }

    private function getLowDocRules($inputs, $naf, $rateChartNumber, $depositPercentage)
    {
        $lowDoc = [];

        $lowDoc['Max NAF Primary/Secondary'] = true;

        if ($rateChartNumber != 3) {
            $lowDoc['Max NAF Primary/Secondary'] = ($inputs['amount_required'] <= 300000);
        }

        $lowDoc['Max NAF Tertiary'] = true;

        if ($rateChartNumber == 3) {
            $lowDoc['Max NAF Tertiary'] = ($inputs['amount_required'] <= 150000);
        }

        $lowDoc['ABN over 2 years'] = ($inputs['abn_registered_term'] >= 2);

        $lowDoc['Prime Mover rules'] = true;

        if ($inputs['sub_asset_type'] != 'Prime Mover') {
            $lowDoc['Prime Mover rules'] = true;
        } elseif (in_array($inputs['residential_status'], ['Mortgage', 'Own Outright']) || $inputs['property_owner'] == 'Yes') {
            $lowDoc['Prime Mover rules'] = ($inputs['gst_registered_term'] >= 2);
        } else {
            $lowDoc['Prime Mover rules'] = false;
        }

        $lowDoc['$50-$250k - Must be GST over 2 years and property owner or 20% deposit'] = true;

        if ($inputs['amount_required'] < 50000) {
            $lowDoc['$50-$250k - Must be GST over 2 years and property owner or 20% deposit'] = true;
        } elseif ($rateChartNumber == 3) {
            $lowDoc['$50-$250k - Must be GST over 2 years and property owner or 20% deposit'] = true;
        } else {
            $lowDoc['$50-$250k - Must be GST over 2 years and property owner or 20% deposit'] = ((in_array($inputs['residential_status'], ['Mortgage', 'Own Outright']) || $inputs['property_owner'] == 'Yes') || $depositPercentage >= 0.20);
        }

        $lowDoc['$50k-$250k must be GST over 2 years'] = true;

        if ($inputs['amount_required'] < 50000) {
            $lowDoc['$50k-$250k must be GST over 2 years'] = true;
        } elseif ($rateChartNumber == 3) {
            $lowDoc['$50k-$250k must be GST over 2 years'] = true;
        } else {
            $lowDoc['$50k-$250k must be GST over 2 years'] = ($inputs['gst_registered_term'] >= 2);
        }

        $lowDoc['Must be GST 2 or more'] = true;

        if ($rateChartNumber != 3) {
            $lowDoc['Must be GST 2 or more'] = true;
        } else {
            $lowDoc['Must be GST 2 or more'] = ($inputs['gst_registered_term'] >= 2);
        }

        $lowDoc['$20k-$150k - must be property owner'] = true;

        if ($inputs['amount_required'] < 20000) {
            $lowDoc['$20k-$150k - must be property owner'] = true;
        } elseif ($rateChartNumber != 3) {
            $lowDoc['$20k-$150k - must be property owner'] = true;
        } else {
            $lowDoc['$20k-$150k - must be property owner'] = (in_array($inputs['residential_status'], ['Mortgage', 'Own Outright']) || $inputs['property_owner'] == 'Yes');
        }

        $lowDoc['Must be GST over 2 years for cars'] = true;

        if ($rateChartNumber != 4) {
            $lowDoc['Must be GST over 2 years for cars'] = true;
        } else {
            $lowDoc['Must be GST 2 or more'] = ($inputs['gst_registered_term'] >= 2);
        }

        return $lowDoc;
    }
}
