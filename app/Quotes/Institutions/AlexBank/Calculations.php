<?php

namespace App\Quotes\Institutions\AlexBank;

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

    public function getTotalActualFees()
    {
        return $this->constants['lender_fee'] + $this->constants['ppsr'];
    }

    public function getActualTerm()
    {
        return min($this->inputs['term_requested'], $this->getMaxAllowableTerm());
    }

    public function getActualBrokerFee()
    {
        return min($this->getMaximumBrokerFee(), $this->inputs['requested_broker_fee']);
    }

    public function getActualResidualAmount()
    {
        return min($this->inputs['balloon_requested'], $this->constants['max_allowable_residual']);
    }

    public function getNAF()
    {
        return $this->getTotalActualFees() + $this->getActualBrokerFee() + $this->inputs['amount_required'];
    }

    public function getLTVApplicable()
    {
        return ($this->inputs['vehicle_condition'] == 'New') ? $this->getLTVOffRetail() : $this->getLTVOffRRP();
    }

    public function getBaseRate()
    {
        $comprehensive_credit_score = null;

        if ($this->inputs['credit_score_range'] > 950) {
            $comprehensive_credit_score = '951 - PLUS';
        } elseif ($this->inputs['credit_score_range'] > 900 && $this->inputs['credit_score_range'] < 951) {
            $comprehensive_credit_score = '901 - 950';
        } elseif ($this->inputs['credit_score_range'] > 850 && $this->inputs['credit_score_range'] < 901) {
            $comprehensive_credit_score = '851 - 900';
        } elseif ($this->inputs['credit_score_range'] > 800 && $this->inputs['credit_score_range'] < 851) {
            $comprehensive_credit_score = '801 - 850';
        } elseif ($this->inputs['credit_score_range'] > 750 && $this->inputs['credit_score_range'] < 801) {
            $comprehensive_credit_score = '751 - 800';
        } elseif ($this->inputs['credit_score_range'] > 700 && $this->inputs['credit_score_range'] < 751) {
            $comprehensive_credit_score = '701 - 750';
        } elseif ($this->inputs['credit_score_range'] > 650 && $this->inputs['credit_score_range'] < 701) {
            $comprehensive_credit_score = '651 - 700';
        } elseif ($this->inputs['credit_score_range'] > 600 && $this->inputs['credit_score_range'] < 651) {
            $comprehensive_credit_score = '601 - 650';
        } elseif ($this->inputs['credit_score_range'] == 0) {
            $comprehensive_credit_score = '651 - 700';
        }

        $result = DB::connection('quotes')->table('alex_bank_auto_base_rates')
            ->where('category', 'Secured')
            ->where('comprehensive_credit_score', $comprehensive_credit_score)
            ->where('age', 'Age 0-7 years')
            ->first();

        return ! (empty($result)) ? $result->rate : 0;
    }

    public function getRates()
    {
        $commissionIncGst = $this->getCommissionIncGst();
        $baseRate = (float) $this->getBaseRate() + $this->rateAddOn();

        return [
            'actual' => [
                'base-rate' => $baseRate,
                'customer-rate' => $baseRate,
                'commission-inc-gst' => (float) $commissionIncGst,
            ],
            'base' => [
                'base-rate' => $baseRate,
                'customer-rate' => $baseRate,
                'commission-inc-gst' => (float) $commissionIncGst,
            ],
            'max' => [
                'base-rate' => $baseRate,
                'customer-rate' => $baseRate,
                'commission-inc-gst' => (float) $commissionIncGst,
            ],
        ];
    }

    public function getMonthlyPayment($baseRate)
    {
        $paymentTerms = ($this->inputs['payment_terms'] == 'In Arrears') ? 0 : 1;

        return CommonHelper::pmt($baseRate / 12, $this->getActualTerm(), $this->getNAF(), $this->getActualResidualAmount(), $paymentTerms) + $this->constants['monthly_account_fee'];
    }

    public function getCommissionIncGst()
    {
        return ($this->inputs['amount_required'] * 2.5) / 100;
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    public function getMaxAllowableTerm()
    {
        if ($this->constants['vehicle_age'] <= 8) {
            return 84;
        } elseif ($this->constants['vehicle_age'] <= 9) {
            return 72;
        } elseif ($this->constants['vehicle_age'] <= 10) {
            return 10;
        } elseif ($this->constants['vehicle_age'] <= 11) {
            return 48;
        } elseif ($this->constants['vehicle_age'] <= 12) {
            return 36;
        } elseif ($this->constants['vehicle_age'] <= 13) {
            return 24;
        } elseif ($this->constants['vehicle_age'] <= 14) {
            return 12;
        } else {
            return 0;
        }
    }

    public function rateAddOn()
    {
        $addOn = 0;

        // Green Vehicle Discount
        if ($this->inputs['electric_vehicle'] == 'Full Electric') {
            $addOn += -1;
        }

        // 6 and 7 year term
        if ($this->getActualTerm() > 60) {
            $addOn += 3;
        }

        return $addOn;
    }

    private function getMaximumBrokerFee()
    {
        if ($this->inputs['amount_required'] >= 50000) {
            return 1990;
        } elseif ($this->inputs['amount_required'] >= 30000) {
            return 1490;
        } elseif ($this->inputs['amount_required'] >= 2100) {
            return 990;
        }
    }

    private function getLTVOffRRP()
    {
        return ($this->inputs['dealer_retail'] > 0) ? $this->getNAF() / $this->inputs['dealer_retail'] : 0;
    }

    private function getLTVOffRetail()
    {
        return ($this->inputs['retail_value'] > 0) ? $this->getNAF() / $this->inputs['retail_value'] : 0;
    }

    private function getComparisonRatePMT()
    {
        $pv = -30000 - $this->getTotalActualFees();

        return CommonHelper::pmt($this->getRates()['actual']['customer-rate'] / 12, 60, -$pv, 0, 0) + $this->constants['monthly_account_fee'];
    }
}
