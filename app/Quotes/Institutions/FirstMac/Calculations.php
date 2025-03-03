<?php

namespace App\Quotes\Institutions\FirstMac;

use App\Quotes\Helpers\Common as CommonHelper;
use Illuminate\Support\Facades\DB;

class Calculations
{
    protected $inputs;

    protected $constants;

    public function __construct($inputs, $constants)
    {
        $this->inputs = $inputs;
        $this->constants = $constants;
    }

    public function getMonthlyPayment($rate)
    {
        return round((CommonHelper::pmt((($rate) / 12), $this->getRequestActualTerm(), $this->getNAF(), $this->getActualResidualAmount(), $this->getPaymentTerms()) + $this->constants['monthly_account_fee']), 2);
    }

    public function getComissionIncGST($type = null)
    {
        if ($type == 'max') {
            return ($this->inputs['asset_broker'] == 'Yes')
                ? round(($this->getConsumerMaxEarn() * 1.1), 2)
                : 0;
        }

        return round(($this->getActualBrokerageExGST() * .011), 2);
    }

    // D21
    public function getCarLoanColumn()
    {
        if ($this->constants['vehicle_age'] < 1 && $this->inputs['vehicle_condition'] == 'New') {
            return 'New';
        } elseif ($this->constants['vehicle_age'] <= 3) {
            return '0-3 years';
        } elseif ($this->constants['vehicle_age'] == 4 || $this->constants['vehicle_age'] == 5) {
            return '4-5 years';
        } elseif ($this->constants['vehicle_age'] == 6 || $this->constants['vehicle_age'] == 7) {
            return '6-7 years';
        } else {
            return '8-12 years';
        }
    }

    // D22
    public function getCarLoanCardedRate()
    {
        $from = '5000';
        $to = 'plus';
        $term = $this->getCarLoanColumn();

        $result = DB::connection('quotes')->table('firstmac_base_rates')
            ->where('category', 'a')
            ->where('amount_financed_from', $from)
            ->where('amount_financed_to', $to)
            ->where('term', $term)
            ->first();

        return (! empty($result)) ? $result->rate : 0;
    }

    public function getConsumerMaxEarn()
    {
        $maxCommsConst['naf'] = $this->getNAF();
        $maxCommsConst['term'] = $this->getRequestActualTerm();
        $maxCommsConst['customer_rate'] = $this->getConsumerMaxRate();
        $maxCommsConst['base_rate'] = $this->getConsumerBaseRate();
        $maxCommsConst['residual_value'] = $this->getActualResidualAmount();
        $maxCommsConst['payment_terms'] = $this->getPaymentTerms();

        $firstMac = new MaxComms($maxCommsConst);

        return $firstMac->getCommissionSplitExGST();
    }

    // D25
    public function getConsumerMaxRate()
    {
        return $this->getCarLoanCardedRate() + $this->getRateLoadings();
    }

    // D27
    public function getRequestedRate()
    {
        return ($this->inputs['asset_broker'] == 'Yes')
            ? ($this->getConsumerMaxRate() - $this->constants['customer_discount_rate'])
            : ($this->getConsumerMaxRate() - 1);
    }

    // D28
    public function getConsumerBaseRate()
    {
        return $this->getConsumerMaxRate() - 2;
    }

    // D29
    public function getActualRate()
    {
        return max(min($this->getConsumerMaxRate(), $this->getRequestedRate()), $this->getConsumerBaseRate());
    }

    // D31
    public function getDiscountApplied()
    {
        return $this->getConsumerMaxRate() - $this->getActualRate();
    }

    // D32
    public function getCommissionRate()
    {
        return 100 - (($this->getDiscountApplied() / 2) * 100);
    }

    // D34
    public function getActualBrokerageExGST()
    {
        return $this->getCommissionRate() * $this->getConsumerMaxEarn();
    }

    // D38
    public function getStartLoan()
    {
        return ($this->constants['vehicle_age'] >= 8) ? 4 : 0;
    }

    // D39
    public function getGreenCar()
    {
        return ($this->isGreenCar() && $this->inputs['vehicle_condition']) ? -0.2 : 0;
    }

    // D40
    public function getNonHomeOwner()
    {
        return (! in_array($this->inputs['residential_status'], ['Own Outright', 'Mortgage']) && $this->inputs['property_owner'] != 'Yes') ? 1.2 : 0;
    }

    // D43
    public function getTermOver60Months()
    {
        return ($this->getRequestActualTerm() > 60) ? .5 : 0;
    }

    // D41
    public function getElectricVehicleDiscount()
    {
        if ($this->inputs['vehicle_condition'] == 'New' && data_get($this->inputs, 'electric_vehicle') == 'Full Electric') {
            return -.5;
        }

        return 0;
    }

    // D37
    public function getRateLoadings()
    {
        return array_sum([$this->getNonHomeOwner(), $this->getElectricVehicleDiscount()]);
    }

    // I25
    public function getTotalActualFees()
    {
        return $this->constants['carloan_est_fee'] + $this->constants['ppsr'];
    }

    // I28
    public function getMaxAcceptableTerm()
    {
        if ($this->constants['vehicle_age'] >= 12) {
            return 36;
        } elseif ($this->constants['vehicle_age'] >= 11) {
            return 48;
        } elseif ($this->constants['vehicle_age'] >= 8 && $this->constants['vehicle_age'] <= 10) {
            return 60;
        }

        return 84;
    }

    // I29
    public function getRequestActualTerm()
    {
        return min($this->inputs['term_requested'], $this->getMaxAcceptableTerm());
    }

    // I30
    public function getPaymentTerms()
    {
        return ($this->inputs['payment_terms'] == 'In Arrears') ? 0 : 1;
    }

    // I32
    public function isGreenCar()
    {
        $result = DB::connection('quotes')->table('firstmac_green_car')
            ->where('nvic', $this->inputs['nvic'])
            ->get();

        return (count($result) > 0) ? true : false;
    }

    // I37
    public function getActualBrokerFee()
    {
        return min($this->constants['maximum_broker_fee'], $this->inputs['requested_broker_fee']);
    }

    // I42
    public function getMaxAllowableResidual()
    {
        return ($this->getRequestActualTerm() <= 60) ? ((float) ($this->inputs['amount_required']) * (float) ($this->getResidualAllowedPercentage())) : 0;
    }

    // I44
    public function getActualResidualAmount()
    {
        return min((float) ($this->inputs['balloon_requested']), $this->getMaxAllowableResidual());
    }

    // I49
    public function getNAF()
    {
        return $this->getTotalActualFees() + $this->getActualBrokerFee() + (float) ($this->inputs['amount_required']);
    }

    // I50
    public function getMaxAllowableNAF()
    {
        return ($this->constants['vehicle_age'] >= 8) ? 50000 : 150000;
    }

    // I53
    public function getRetailValue()
    {
        return ($this->inputs['vehicle_condition'] == 'New') ? $this->inputs['dealer_retail'] : $this->inputs['retail_value'];
    }

    // I55
    public function getLTVoffTrade()
    {
        return ($this->inputs['trade_value'] != 0) ? ($this->getNAF() / $this->inputs['trade_value']) : 0;
    }

    // I56
    public function getLTVoffRetail()
    {
        $retailValue = (float) $this->getRetailValue();

        return ($retailValue != 0) ? ($this->getNAF() / $retailValue) : 0;
    }

    // for table L50
    // N56
    public function getRow()
    {
        return ($this->inputs['vehicle_condition'] == 'New') ? 'New Assets' : 'Used Assets';
    }

    // N57
    public function getTermColumn()
    {
        $term = $this->getRequestActualTerm();

        return ($term <= 60) ? $term : '>60';
    }

    // N59
    public function getResidualAllowedPercentage()
    {
        if ($this->constants['vehicle_age'] > 4) {
            return 0;
        }

        $result = DB::connection('quotes')->table('firstmac_allowable_residuals')
            ->where('type', $this->getRow())
            ->where('term', $this->getTermColumn())
            ->first();

        return (! empty($result)) ? $result->residual : 0;
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    public function getNegativeEquity()
    {
        return $this->inputs['payout_amount'] - $this->inputs['trade_in_amount'] - $this->inputs['deposit'];
    }

    private function getComparisonRatePMT()
    {
        $pv = -30000 - $this->getTotalActualFees();

        return CommonHelper::pmt($this->getActualRate() / 12, 60, -$pv, 0, 0) + $this->constants['monthly_account_fee'];
    }
}
