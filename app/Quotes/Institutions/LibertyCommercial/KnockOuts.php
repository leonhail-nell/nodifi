<?php

namespace App\Quotes\Institutions\LibertyCommercial;

class KnockOuts
{
    protected $term = false;

    protected $commercialOnly = false;

    protected $previousBankrupt = false;

    protected $maxLoanSize = false;

    protected $doesntQualify = false;

    protected $ltv = false;

    protected $acceptableAssets = false;

    protected $nafNonGST = false;

    protected $ltvBRenters = false;

    protected $ltvCRenters = false;

    protected $lowDocNonHomeowners = false;

    protected $noDocRules = false;

    protected $noSaleAndBuyBack = false;

    public function proceed()
    {
        return $this->term && $this->commercialOnly && $this->previousBankrupt && $this->maxLoanSize
            && $this->ltv && $this->acceptableAssets && $this->doesntQualify
            && $this->nafNonGST && $this->ltvBRenters && $this->ltvCRenters && $this->lowDocNonHomeowners
            && $this->noDocRules && $this->noSaleAndBuyBack;
    }

    public function summary()
    {
        return [
            'term' => $this->term ? 'Pass' : 'Fail',
            'commercialOnly' => $this->commercialOnly ? 'Pass' : 'Fail',
            'previousBankrupt' => $this->previousBankrupt ? 'Pass' : 'Fail',
            'maxLoanSize' => $this->maxLoanSize ? 'Pass' : 'Fail',
            'doesntQualify' => $this->doesntQualify ? 'Pass' : 'Fail',
            'ltv' => $this->ltv ? 'Pass' : 'Fail',
            'acceptableAssets' => $this->acceptableAssets ? 'Pass' : 'Fail',
            'nafNonGST' => $this->nafNonGST ? 'Pass' : 'Fail',
            'ltvBRenters' => $this->ltvBRenters ? 'Pass' : 'Fail',
            'ltvCRenters' => $this->ltvCRenters ? 'Pass' : 'Fail',
            'lowDocNonHomeowners' => $this->lowDocNonHomeowners ? 'Pass' : 'Fail',
            'noDocRules' => $this->noDocRules ? 'Pass' : 'Fail',
            'noSaleAndBuyBack' => $this->noSaleAndBuyBack ? 'Pass' : 'Fail',
        ];
    }

    public function assessTerm($actualTerm)
    {
        $this->term = $actualTerm >= 24;
    }

    public function assessCommercialOnly($loanProduct)
    {
        $this->commercialOnly = ($loanProduct == 'Commercial Asset');
    }

    public function assessPreviousBankrupt($previousBankrupt)
    {
        $this->previousBankrupt = ($previousBankrupt == 'No' || blank($previousBankrupt));
    }

    public function assessMaxLoanSize($naf, $maxAllowableNaf)
    {
        $this->maxLoanSize = ($naf <= $maxAllowableNaf);
    }

    public function assessDoesntQualify($tier)
    {
        $this->doesntQualify = (! blank($tier));
    }

    public function assessLtv($retailGlassesValue, $assetType, $maxAllowableLtv, $ltvApplicable)
    {
        if ($retailGlassesValue != 0) {
            if ($assetType == 'Motor Vehicle') {
                $this->ltv = ! (($maxAllowableLtv + 1) <= $ltvApplicable);
            }
        } else {
            $this->ltv = true;
        }
    }

    public function assessAcceptableAssets($assetType)
    {
        $this->acceptableAssets = ($assetType == 'Motor Vehicle');
    }

    public function assessNafNonGST($naf, $gst)
    {
        if ($gst == 0) {
            $this->nafNonGST = ($naf <= 35000);
        } else {
            $this->nafNonGST = true;
        }
    }

    public function assessLtvBRenters($retailGlassesValue, $deposit, $tier)
    {
        if ($tier == 'B (renter)' && $retailGlassesValue == 0) {
            $this->ltvBRenters = ($deposit >= 10);
        } else {
            $this->ltvBRenters = true;
        }
    }

    public function assessLtvCRenters($retailGlassesValue, $deposit, $tier)
    {
        if ($tier == 'C (renter)' && $retailGlassesValue == 0) {
            $this->ltvCRenters = ($deposit >= 20);
        } else {
            $this->ltvCRenters = true;
        }
    }

    public function assessLowDocNonHomeowners($isSelfDec, $residentialStatus, $propertyOwner, $deposit)
    {
        if ($isSelfDec && ($residentialStatus != 'Mortgage' && $residentialStatus != 'Own Outright' && $propertyOwner != 'Yes') && $deposit < 10) {
            $this->lowDocNonHomeowners = false;
        } else {
            $this->lowDocNonHomeowners = true;
        }
    }

    public function assessNoDocRules($incomeVerification, $tier)
    {
        if ($incomeVerification != 'Self Declaration') {
            $this->noDocRules = true;
        } else {
            if (in_array($tier, ['AAA', 'AA'])) {
                $this->noDocRules = true;
            }
        }
    }

    public function assessVendorType($vendorType)
    {
        $this->noSaleAndBuyBack = ($vendorType !== 'Sale & Buy Back');
    }
}
