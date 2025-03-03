<?php

namespace App\Quotes\Institutions\AFS;

use AllowDynamicProperties;

#[AllowDynamicProperties]
class KnockOuts
{
    protected $term = false;

    protected $ltv = false;

    protected $asset_backing = false;

    protected $commercial_fast_track = false;

    protected $credit_score = false;

    protected $bankrupt = false;

    protected $min_loan_size = false;

    protected $max_loan_size = false;

    protected $asset_type = false;

    protected $refinance = false;

    protected $commercial_asset_type = false;

    public function proceed()
    {
        if ($this->term && $this->ltv && $this->commercial_fast_track && $this->credit_score && $this->bankrupt && $this->min_loan_size
            && $this->max_loan_size && $this->asset_type && $this->refinance && $this->commercial_asset_type) {
            return true;
        }

        return false;
    }

    public function summary()
    {
        return [
            'term' => $this->term ? 'Pass' : 'Fail',
            'ltv' => $this->ltv ? 'Pass' : 'Fail',
            'commercial_fast_track' => $this->commercial_fast_track ? 'Pass' : 'Fail',
            'credit_score' => $this->credit_score ? 'Pass' : 'Fail',
            'bankrupt' => $this->bankrupt ? 'Pass' : 'Fail',
            'min_loan_size' => $this->min_loan_size ? 'Pass' : 'Fail',
            'max_loan_size' => $this->max_loan_size ? 'Pass' : 'Fail',
            'asset_type' => $this->asset_type ? 'Pass' : 'Fail',
            'refinance' => $this->refinance ? 'Pass' : 'Fail',
            'commercial_asset_type' => $this->commercial_asset_type ? 'Pass' : 'Fail',
        ];
    }

    public function assessTerms($acceptableTerm)
    {
        $this->term = $acceptableTerm > 12 ? true : false;
    }

    public function assessLTV($retailValue, $maxAllowedLTVNaf, $ltvOffRetailNaf)
    {
        $this->ltv = $retailValue > 100 ? (($ltvOffRetailNaf > $maxAllowedLTVNaf) ? false : true) : true;
    }

    // public function assessAssetBacking($residentialSituation)
    // {
    //     $this->asset_backing = ($residentialSituation == "Own Outright" || $residentialSituation == "Mortgage") ? true : false;
    // }

    public function assessCommercialFastTrack($loanProduct, $abnRegisteredTerm, $residentialSituation, $vehiclePurchasePrice, $deposit, $creditHistory, $gstRegisteredTerm, $incomeVerification, $naf, $propertyOwner)
    {
        if ($loanProduct == 'Consumer Asset') {
            $this->commercial_fast_track = true;
        } else {
            $this->commercial_fast_track = true;

            if (in_array($incomeVerification, ['Lite Documentation', 'Self Declaration'])
                && $this->fastTrackGuidelines($abnRegisteredTerm, $creditHistory, $gstRegisteredTerm, $residentialSituation, $propertyOwner, $naf, $incomeVerification) > 0) {
                $this->commercial_fast_track = false;
            }
        }
    }

    public function assessCreditScore($creditScore)
    {
        if (is_numeric($creditScore)) {
            $result = $creditScore < 350 && $creditScore > 0 ? false : true;
        } else {
            $result = true;
        }

        $this->credit_score = $result;
    }

    public function assessBrankrupt($loanProduct, $previousBankrupt)
    {
        $this->bankrupt = (($loanProduct == 'Commercial Asset' && $previousBankrupt != 'Yes') || $loanProduct == 'Consumer Asset');
    }

    public function assessMinLoanSize($dealType, $naf)
    {
        $this->min_loan_size = $dealType == 'Commercial' ? ($naf < 1500 ? false : true) : ($naf < 5000 ? false : true);
    }

    public function assessMaxLoanSize($naf, $maxAllowedNAF)
    {
        $this->max_loan_size = (float) $naf <= (float) $maxAllowedNAF;
    }

    public function assessAssetType($assetType, $subAssetType)
    {
        $asset_bag = [
            'Motor Vehicle',
            'Agricultural Machinery',
            'Motorbike - Road Registered',
            'Caravan',
            'Motorhome',
            'Camper Trailer',
            'Boat - Trailered',
            'Jetski',
        ];

        $this->asset_type = in_array($assetType, $asset_bag) || in_array($subAssetType, $asset_bag);
    }

    public function assessRefinanceAndSaleBuyBack($vendorType)
    {
        $this->refinance = ! in_array($vendorType, ['Refinance', 'Sale & Buy Back']);
    }

    public function assessCommercialAssetType($loanProduct, $assetType)
    {
        $this->commercial_asset_type = $loanProduct == 'Commercial Asset' ? ($assetType == 'Motor Vehicle' ? true : false) : true;
    }

    private function fastTrackGuidelines($abnRegisteredTerm, $creditHistory, $gstRegisteredTerm, $residentialSituation, $propertyOwner, $naf, $incomeVerification)
    {
        $rules = 0;
        // ABN 2+ Years
        ((float) $abnRegisteredTerm >= 2 || (float) $abnRegisteredTerm == 0) ? 0 : $rules++;

        // Clean Credit
        ($creditHistory == 'No Infringements') ? 0 : $rules++;

        // Max $35k if not GST reg
        ($naf > 35000 && (float) $gstRegisteredTerm < 0.5) ? $rules++ : 0;

        // Max $50 if not homeowner
        if (! in_array($residentialSituation, ['Mortgage', 'Own Outright']) && $propertyOwner == 'No') {
            ($naf > 50000) ? $rules++ : 0;
        }

        // Max $75k for self-dec
        if (in_array($incomeVerification, ['Lite Documentation', 'Self Declaration'])) {
            ($naf > 75000) ? $rules++ : 0;
        }

        return $rules;
    }
}
