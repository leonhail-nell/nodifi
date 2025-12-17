<?php

namespace App\Quotes\Institutions\WisrAuto;

use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeLeisure;
use App\Quotes\Data\Input;

class KnockOuts
{
    protected $term = false;

    protected $loan_usage = false;

    protected $ltv;

    protected $asset_type;

    protected $min_loan_size;

    protected $max_loan_size;

    protected $credit_score;

    protected $previous_bankrupt;

    public function __construct(protected Input $input, protected Calculations $calc) {}

    public function proceed()
    {
        if ($this->term
            && $this->loan_usage && $this->ltv
            && $this->asset_type && $this->min_loan_size
            && $this->max_loan_size && $this->credit_score && $this->previous_bankrupt) {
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
            'asset_type' => $this->asset_type ? 'Pass' : 'Fail',
            'min_loan_size' => $this->min_loan_size ? 'Pass' : 'Fail',
            'max_loan_size' => $this->max_loan_size ? 'Pass' : 'Fail',
            'credit_score' => $this->credit_score ? 'Pass' : 'Fail',
            'previous_bankrupt' => $this->previous_bankrupt ? 'Pass' : 'Fail',
        ];
    }

    /**
     * FORMULA
     * =IF(J26<36,"Fail","Pass")
     */
    public function assessTerm($actualTerm)
    {
        $this->term = ($actualTerm < 36) ? false : true;
    }

    /**
     * FORMULA
     * =IF(Inputs!C3="Consumer Asset","Pass","Fail")
     */
    public function assessLoanUsage($loanProduct)
    {
        $this->loan_usage = ($loanProduct == 'Consumer Asset') ? true : false;
    }

    /**
     * FORMULA
     * =IF(J46=0,"Pass",IF((J51+1%)<=J50,"Fail","Pass"))
     */
    public function assessLTV($maxAllowableLTV, $ltvApplicable)
    {
        if ($ltvApplicable == 0) {
            $this->ltv = true;
        } elseif (($maxAllowableLTV + 100) <= $ltvApplicable) {
            $this->ltv = false;
        } else {
            $this->ltv = true;
        }
    }

    public function assessAssetType(): void
    {
        $this->asset_type = ($this->input->assetType === AssetType::MotorVehicle->value ||
        in_array($this->input->subAssetType, [
            AssetTypeLeisure::Caravan->value,
            AssetTypeLeisure::CamperTrailer->value,
            AssetTypeLeisure::MotorbikeRoadRegistered->value,
        ]));
    }

    /**
     * FORMULA
     * =IF(J41<5000, "Fail", "Pass")
     */
    public function assessMinLoanSize($requiredAmount)
    {
        $this->min_loan_size = $requiredAmount >= 10000;
    }

    /**
     * FORMULA
     * =IF(J41>60000, "Fail", "Pass")
     */
    public function assessMaxLoanSize($naf, $max_lend)
    {
        $this->max_loan_size = ($naf > $max_lend) ? false : true;
    }

    public function assessCreditScore(): void
    {
        $this->credit_score = $this->input->creditScoreRange === 0 || $this->input->creditScoreRange >= 450;
    }

    public function assessBankrupt($previousBankrupt)
    {
        $this->previous_bankrupt = $previousBankrupt !== 'Yes';
    }
}
