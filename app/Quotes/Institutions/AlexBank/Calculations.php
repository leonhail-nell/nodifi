<?php

namespace App\Quotes\Institutions\AlexBank;

use App\Quotes\Data\Input;
use App\Quotes\Helpers\Common as CommonHelper;
use Illuminate\Support\Facades\DB;

class Calculations implements Definitions
{
    public function __construct(protected Input $input) {}

    public function getTotalActualFees()
    {
        return static::LENDER_FEE + static::PPSR;
    }

    public function getActualTerm()
    {
        return min($this->input['term_requested'], $this->getMaxAllowableTerm());
    }

    public function getActualBrokerFee()
    {
        return min($this->getMaximumBrokerFee(), $this->input['requested_broker_fee']);
    }

    public function getActualResidualAmount()
    {
        return min($this->input['balloon_requested'], static::MAX_ALLOWABLE_RESIDUAL);
    }

    public function getNAF()
    {
        return $this->getTotalActualFees() + $this->getActualBrokerFee() + $this->input['amount_required'];
    }

    public function getLTVApplicable()
    {
        return ($this->input['vehicle_condition'] == 'New') ? $this->getLTVOffRetail() : $this->getLTVOffRRP();
    }

    public function getBaseRate()
    {
        $comprehensive_credit_score = null;

        if ($this->input['credit_score_range'] > 950) {
            $comprehensive_credit_score = '951 - PLUS';
        } elseif ($this->input['credit_score_range'] > 900 && $this->input['credit_score_range'] < 951) {
            $comprehensive_credit_score = '901 - 950';
        } elseif ($this->input['credit_score_range'] > 850 && $this->input['credit_score_range'] < 901) {
            $comprehensive_credit_score = '851 - 900';
        } elseif ($this->input['credit_score_range'] > 800 && $this->input['credit_score_range'] < 851) {
            $comprehensive_credit_score = '801 - 850';
        } elseif ($this->input['credit_score_range'] > 750 && $this->input['credit_score_range'] < 801) {
            $comprehensive_credit_score = '751 - 800';
        } elseif ($this->input['credit_score_range'] > 700 && $this->input['credit_score_range'] < 751) {
            $comprehensive_credit_score = '701 - 750';
        } elseif ($this->input['credit_score_range'] > 650 && $this->input['credit_score_range'] < 701) {
            $comprehensive_credit_score = '651 - 700';
        } elseif ($this->input['credit_score_range'] > 600 && $this->input['credit_score_range'] < 651) {
            $comprehensive_credit_score = '601 - 650';
        } elseif ($this->input['credit_score_range'] == 0) {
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
        $paymentTerms = ($this->input['payment_terms'] == 'In Arrears') ? 0 : 1;

        return CommonHelper::pmt($baseRate / 12, $this->getActualTerm(), $this->getNAF(), $this->getActualResidualAmount(), $paymentTerms) + static::MONTHLY_ACCOUNT_FEE;
    }

    public function getCommissionIncGst()
    {
        return ($this->input['amount_required'] * 2.5) / 100;
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    public function getMaxAllowableTerm(): int
    {
        $age = $this->input->securityAge();

        return match (true) {
            $age <= 8 => 84,
            $age <= 9 => 72,
            $age <= 10 => 60,
            $age <= 11 => 48,
            $age <= 12 => 36,
            $age <= 13 => 24,
            $age <= 14 => 12,
            default => 0
        };
    }

    public function rateAddOn(): float
    {
        return collect([
            $this->greenVehicleDiscountAddOn(),
            $this->sixAndSevenYearTermAddOn(),
        ])->sum();
    }

    public function greenVehicleDiscountAddOn(): float
    {
        return $this->input['electric_vehicle'] === 'Full Electric'
            ? static::RATE_ADD_ONS['green vehicle discount']
            : 0.0;
    }

    public function sixAndSevenYearTermAddOn(): float
    {
        return $this->getActualTerm() > 60
            ? static::RATE_ADD_ONS['6 and 7 year term loading']
            : 0.0;
    }

    private function getMaximumBrokerFee()
    {
        if ($this->input['amount_required'] >= 50000) {
            return 1990;
        } elseif ($this->input['amount_required'] >= 30000) {
            return 1490;
        } elseif ($this->input['amount_required'] >= 2100) {
            return 990;
        }
    }

    private function getLTVOffRRP()
    {
        return ($this->input['dealer_retail'] > 0) ? $this->getNAF() / $this->input['dealer_retail'] : 0;
    }

    private function getLTVOffRetail()
    {
        return ($this->input['retail_value'] > 0) ? $this->getNAF() / $this->input['retail_value'] : 0;
    }

    private function getComparisonRatePMT()
    {
        $pv = -30000 - $this->getTotalActualFees();

        return CommonHelper::pmt($this->getRates()['actual']['customer-rate'] / 12, 60, -$pv, 0, 0) + static::MONTHLY_ACCOUNT_FEE;
    }
}
