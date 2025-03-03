<?php

namespace App\Quotes\Institutions\Pepper;

class KnockOuts
{
    protected $term = false;

    protected $commercialOnly = false;

    protected $previousBankrupt = false;

    protected $maxLoanSize = false;

    protected $refinance = false;

    protected $ltv = false;

    protected $unacceptableAssets = false;

    protected $fastTrackAbn = false;

    protected $privateSale = false;

    protected $tierCAsset = false;

    protected $caravansTierAandBOnly = false;

    protected $maxLoanSizeFullDoc = false;

    protected $tierCResidence = false;

    protected $depositRulesTierBC = false;

    public function proceed()
    {
        if ($this->term && $this->commercialOnly && $this->previousBankrupt && $this->maxLoanSize && $this->refinance
            && $this->ltv && $this->unacceptableAssets && $this->fastTrackAbn && $this->privateSale
            && $this->tierCAsset && $this->tierCResidence && $this->depositRulesTierBC && $this->maxLoanSizeFullDoc) {
            return true;
        }

        return false;
    }

    public function summary()
    {
        return [
            'term' => $this->term ? 'Pass' : 'Fail',
            'commercialOnly' => $this->commercialOnly ? 'Pass' : 'Fail',
            'previousBankrupt' => $this->previousBankrupt ? 'Pass' : 'Fail',
            'maxLoanSize' => $this->maxLoanSize ? 'Pass' : 'Fail',
            'refinance' => $this->refinance ? 'Pass' : 'Fail',
            'ltv' => $this->ltv ? 'Pass' : 'Fail',
            'unacceptableAssets' => $this->unacceptableAssets ? 'Pass' : 'Fail',
            'fastTrackAbn' => $this->fastTrackAbn ? 'Pass' : 'Fail',
            'privateSale' => $this->privateSale ? 'Pass' : 'Fail',
            'tierCAsset' => $this->tierCAsset ? 'Pass' : 'Fail',
            'caravansTierAandBOnly' => $this->caravansTierAandBOnly ? 'Pass' : 'Fail',
            'maxLoanSizeFullDoc' => $this->maxLoanSizeFullDoc ? 'Pass' : 'Fail',
            'tierCResidence' => $this->tierCResidence ? 'Pass' : 'Fail',
            'depositRulesTierBC' => $this->depositRulesTierBC ? 'Pass' : 'Fail',
        ];
    }

    public function assessTerm($actualTerm)
    {
        $this->term = ($actualTerm < 12) ? false : true;
    }

    public function assessCommercialOnly($loanProduct)
    {
        $this->commercialOnly = ($loanProduct == 'Commercial Asset') ? true : false;
    }

    public function assessPreviousBankrupt($isPreviousBankrupt)
    {
        $this->previousBankrupt = ($isPreviousBankrupt == 'Yes') ? false : true;
    }

    public function assessMaxLoanSizeIfSelfDec($isSelfDec, $naf, $actualComGst, $maxAllowableNAF)
    {
        if ($isSelfDec == 'No') {
            $this->maxLoanSize = true;
        } else {
            $this->maxLoanSize = ($naf + $actualComGst <= $maxAllowableNAF);
        }
    }

    public function assessRefinance($vendorType)
    {
        $this->refinance = ($vendorType == 'Refinance') ? false : true;
    }

    public function assessLtv($assetType, $retailGlassesValue, $ltvApplicable, $maxAllowableLtv)
    {
        if ($retailGlassesValue != 0) {
            if ($assetType == 'Motor Vehicle') {
                $this->ltv = ! (($maxAllowableLtv + 1) <= $ltvApplicable);
            }
        } else {
            $this->ltv = true;
        }
    }

    public function assessUnacceptableAssets($subAssetType, $isMarine)
    {
        if ($isMarine > 0 || $subAssetType == 'Prime Mover') {
            $this->unacceptableAssets = false;
        } else {
            $this->unacceptableAssets = true;
        }
    }

    public function assessFastTrackAbn($isSelfDec, $abnTerm)
    {
        if ($isSelfDec == 'No') {
            $this->fastTrackAbn = true;
        } elseif ($abnTerm == 0 || $abnTerm >= 2) {
            $this->fastTrackAbn = true;
        } else {
            $this->fastTrackAbn = false;
        }
    }

    public function assessPrivateSale($vendorType, $assetCategory)
    {
        $this->privateSale = ($vendorType == 'Private Sale' && $assetCategory == 'TERTIARY') ? false : true;
    }

    public function assessTierCAsset($tier, $assetCategory)
    {
        $this->tierCAsset = ($tier == 'C' && $assetCategory != 'PRIME') ? false : true;
    }

    public function accessCaravansTierAandBOnly($subAssetType, $tier)
    {
        $this->caravansTierAandBOnly = true;

        if (! in_array($subAssetType, ['Caravan', 'Motorhome', 'Camper Trailer'])) {
            $this->caravansTierAandBOnly = ($tier !== 'C');
        }
    }

    public function accessMaxLoanSizeFullDoc($isSelfDec, $actualComGst, $maxAllowableNAFFullDoc, $naf)
    {
        $this->maxLoanSizeFullDoc = ($isSelfDec == 'Yes' || ($naf + $actualComGst <= $maxAllowableNAFFullDoc));
    }

    public function assessTierCResidenceRestrictions($tier, $propertyOwner, $residential)
    {
        $this->tierCResidence = true;

        if ($tier == 'C') {
            if ($propertyOwner == 'No' && in_array($residential, ['Boarder', 'Living With Parents', 'Employer Provided'])) {
                $this->tierCResidence = false;
            }
        }
    }

    public function assessDepositRulesTierBC($tier, $depositPercentage, $residenceDetailed)
    {
        $this->depositRulesTierBC = ($tier == 'A');

        if ($tier == 'B') {
            if ($depositPercentage < .2) {
                $this->depositRulesTierBC = ($residenceDetailed == 'Mortgage');
            }

            $this->depositRulesTierBC = true;
        }

        if ($tier == 'C') {
            $this->depositRulesTierBC = ($depositPercentage >= .1);
        }
    }
}
