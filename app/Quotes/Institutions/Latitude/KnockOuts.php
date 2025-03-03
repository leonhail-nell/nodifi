<?php

namespace App\Quotes\Institutions\Latitude;

class KnockOuts
{
    protected $term = false;

    protected $loan_usage = false;

    protected $ltv = false;

    protected $previous_bankrupt = false;

    protected $asset_type = false;

    protected $asset_age = false;

    protected $max_loan_size = false;

    protected $min_loan_size = false;

    protected $credit_score = false;

    protected $vendor_type = false;

    protected $asset_value = false;

    public function proceed()
    {
        if ($this->term && $this->loan_usage && $this->ltv && $this->previous_bankrupt && $this->asset_type
            && $this->asset_age && $this->max_loan_size && $this->min_loan_size && $this->credit_score && $this->vendor_type
            && $this->asset_value) {
            return true;
        }

        return false;
    }

    public function summary()
    {
        return [
            'term' => $this->term ? 'Pass' : 'Fail',
            'loan_usage' => $this->loan_usage ? 'Pass' : 'Fail',
            'ltv' => $this->ltv ? 'Pass' : 'Fail',
            'previous_bankrupt' => $this->previous_bankrupt ? 'Pass' : 'Fail',
            'asset_type' => $this->asset_type ? 'Pass' : 'Fail',
            'asset_age' => $this->asset_age ? 'Pass' : 'Fail',
            'max_loan_size' => $this->max_loan_size ? 'Pass' : 'Fail',
            'min_loan_size' => $this->min_loan_size ? 'Pass' : 'Fail',
            'credit_score' => $this->credit_score ? 'Pass' : 'Fail',
            'vendor_type' => $this->vendor_type ? 'Pass' : 'Fail',
            'asset_value' => $this->asset_value ? 'Pass' : 'Fail',
        ];
    }

    public function assessTerm($actualTerm)
    {
        $this->term = ($actualTerm > 23);
    }

    public function assessLoanUsage($loanProduct)
    {
        $this->loan_usage = ($loanProduct == 'Consumer Asset');
    }

    public function assessLTV($assetCategory, $vehiclePurchasePrice, $retailCarValue, $applicableLTV, $maxAllowableLTV)
    {
        if ($assetCategory == 'Motor') {
            if ($retailCarValue == 0) {
                $this->ltv = true;
            } elseif (($maxAllowableLTV + 0.01) <= $applicableLTV) {
                $this->ltv = false;
            } else {
                $this->ltv = true;
            }
        } else {
            if ($vehiclePurchasePrice == 0) {
                $this->ltv = true;
            } elseif (($maxAllowableLTV + 0.01) <= $applicableLTV) {
                $this->ltv = false;
            } else {
                $this->ltv = true;
            }
        }
    }

    public function assessPreviousBankrupt($previousBankrupt)
    {
        $this->previous_bankrupt = ($previousBankrupt == '' || $previousBankrupt == 'No');
    }

    public function assessAssetType($assetType)
    {
        $this->asset_type = ($assetType == 'Motor Vehicle' || $assetType == 'Leisure Goods' || $assetType == 'Agricultural Machinery');
    }

    public function assessAssetAge($actualTerm)
    {
        $this->asset_age = ($actualTerm > 0);
    }

    public function assessMaxLoanSize($naf)
    {
        $this->max_loan_size = ($naf <= 200000);
    }

    public function assessMinLoanSize($naf, $assetCategory)
    {
        if ($assetCategory == 'Bike') {
            $this->min_loan_size = ($naf >= 3000);
        } else {
            $this->min_loan_size = ($naf >= 5000);
        }
    }

    public function assessCreditScore($creditScore)
    {
        $this->credit_score = ($creditScore >= 475 || $creditScore == 0);
    }

    public function assessVendorType($vendorType)
    {
        $this->vendor_type = (in_array($vendorType, ['Dealer', 'Private Sale']));
    }

    public function assessAssetValue($retailCarValue)
    {
        $this->asset_value = ! ($retailCarValue > 100 && $retailCarValue < 10000);
    }
}
