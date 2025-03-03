<?php

namespace App\Quotes\Institutions\FirstMac;

use App\Quotes\Helpers\Common as CommonHelper;

class MaxComms
{
    const COST_CAPITAL = 0.1;

    protected $loan_amount;

    protected $term;

    protected $base_rate;

    protected $residual_value;

    protected $payment_terms;

    protected $num_months;

    protected $cost_capital;

    protected $naf;

    protected $customer_rate;

    public function __construct($constants)
    {
        $this->naf = $constants['naf'];
        $this->term = $constants['term'];
        $this->customer_rate = $constants['customer_rate'];
        $this->base_rate = $constants['base_rate'];
        $this->residual_value = $constants['residual_value'];
        $this->payment_terms = $constants['payment_terms'];
    }

    public function paymentAtCustomerRate()
    {
        return CommonHelper::pmt((($this->customer_rate) / 12), $this->term, $this->naf, $this->residual_value, $this->payment_terms);
    }

    public function paymentAtBaseRate()
    {
        return CommonHelper::pmt((($this->base_rate) / 12), $this->term, $this->naf, $this->residual_value, $this->payment_terms);
    }

    public function getOvers()
    {
        $diffInPayment = $this->paymentAtCustomerRate() - $this->paymentAtBaseRate();

        return round(-CommonHelper::pv(self::COST_CAPITAL / 12, $this->term, $diffInPayment, 0, 0), 2);
    }

    public function getCommissionSplitExGST()
    {
        return $this->getOvers() * 1;
    }

    public function getCommissionExGSTNafPercentage()
    {
        return round(($this->getCommissionSplitExGST() / $this->naf) * 100, 2);
    }

    public function getCommissionSplitIncGST()
    {
        return $this->getCommissionSplitExGST() * 1.1;
    }

    public function getCommissionIncGSTNafPercentage()
    {
        return round(($this->getCommissionSplitIncGST() / $this->naf) * 100, 2);
    }
}
