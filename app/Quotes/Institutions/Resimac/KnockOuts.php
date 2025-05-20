<?php

namespace App\Quotes\Institutions\Resimac;

use App\Quotes\Data\Input;

class KnockOuts implements Definitions
{
    protected $term = false;

    protected $loan_usage = false;

    protected $loan_minimum = false;

    protected $max_loan = false;

    protected $deposit = false;

    protected $credit_history = false;

    protected $gst_registered = false;

    protected $asset_knock_out = false;

    protected $credit_score = false;

    protected $ltv = false;

    protected $gst_rules_self_dec = false;

    protected $customKnockout = false;

    protected $primeMoverPropertyOwner = false;

    public function __construct(protected Input $input, protected Calculations $calculations) {}

    public function proceed()
    {
        if (
            $this->term && $this->loan_usage && $this->loan_minimum && $this->max_loan
            && $this->deposit && $this->credit_history && $this->asset_knock_out
            && $this->credit_score && $this->ltv && $this->customKnockout && $this->primeMoverPropertyOwner
        ) {
            return true;
        }

        return false;
    }

    public function summary()
    {
        return [
            'term' => $this->term ? 'Pass' : 'Fail',
            'loan_usage' => $this->loan_usage ? 'Pass' : 'Fail',
            'loan_minimum' => $this->loan_minimum ? 'Pass' : 'Fail',
            'max_loan' => $this->max_loan ? 'Pass' : 'Fail',
            'customKnockout' => $this->customKnockout ? 'Pass' : 'Fail',
            'deposit' => $this->deposit ? 'Pass' : 'Fail',
            'credit_history' => $this->credit_history ? 'Pass' : 'Fail',
            'asset_knock_out' => $this->asset_knock_out ? 'Pass' : 'Fail',
            'credit_score' => $this->credit_score ? 'Pass' : 'Fail',
            'ltv' => $this->ltv ? 'Pass' : 'Fail',
            'primeMoverPropertyOwner' => $this->primeMoverPropertyOwner ? 'Pass' : 'Fail',
        ];
    }

    public function assessTerm()
    {
        $this->term = ($this->calculations->getActualTerm() < 12) ? false : true;
    }

    public function assessLoanUsage()
    {
        $this->loan_usage = $this->input['loan_product'] == 'Commercial Asset' ? true : false;
    }

    public function assessLoanMinimum()
    {
        $this->loan_minimum = $this->input['amount_required'] < 10000 ? false : true;
    }

    public function assesMaxLoanRules()
    {
        $this->max_loan = ($this->input['amount_required'] > $this->calculations->getActualMaxLoanSize()) ? false : true;
    }

    public function assetDepositRules()
    {
        if ($this->input->isPropertyOwner()) {
            $this->deposit = true;
        } else {
            $this->deposit = ($this->input['asset_type'] == 'Motor Vehicle')
                ? $this->calculations->getNonAsset10Deposit()
                : $this->calculations->getNonAsset20Deposit();
        }
    }

    public function assesCreditHistoryandBankruptcy()
    {
        $this->credit_history = ($this->input['credit_history'] == 'Unpaid Infringements' || $this->input['previous_bankrupt'] == 'Yes') ? false : true;
    }

    public function assesGSTRegistration()
    {
        $this->gst_registered = ($this->input['abn_registered_term'] > 0 && $this->input['gst_registered_term'] < 1) ? false : true;
    }

    public function assesAssetKnockOut()
    {
        $this->asset_knock_out = array_sum($this->calculations->getRateChartSelection()) > 0;
    }

    public function assessCreditScore()
    {
        $this->credit_score = ($this->input['credit_score_range'] > 549 || $this->input['credit_score_range'] == 0);
    }

    public function assessLTVKnockout()
    {
        $this->ltv = ! (($this->calculations->getLTVApplicable() * 100) > static::MAX_ALLOWABLE_LTV);
    }

    public function assessGstRulesSelfDec()
    {
        $this->gst_rules_self_dec = ! ($this->input['business_income_verification_method'] == 'Self Declaration'
            && ($this->input['abn_registered_term'] > 0 && $this->input['gst_registered_term'] < 2));
    }

    public function assessCustomKnockout()
    {
        $this->customKnockout = ($this->input['credit_score_range'] == 0 || $this->input['credit_score_range'] >= $this->calculations->getActuaCreditScore());
    }

    public function assessPrimeMoverPropertyOwner()
    {
        if ($this->input['sub_asset_type'] === 'Prime Mover') {
            $this->primeMoverPropertyOwner = $this->input->isPropertyOwner();
        } else {
            $this->primeMoverPropertyOwner = true;
        }
    }
}
