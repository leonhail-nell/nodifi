<?php

namespace App\Quotes\Institutions\MetroConsumer;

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

    public function getActualBrokerFee()
    {
        return min($this->constants['max_broker_fee'], $this->inputs['requested_broker_fee']);
    }

    public function getTotalActualFees()
    {
        return $this->getLenderFee() + $this->constants['ppsr'];
    }

    // year of vehicle
    public function getMaxAllowableTerm()
    {
        if ($this->constants['vehicle_age'] <= 8) {
            return 84;
        } elseif ($this->constants['vehicle_age'] <= 9) {
            return 72;
        } elseif ($this->constants['vehicle_age'] <= 10) {
            return 60;
        } elseif ($this->constants['vehicle_age'] <= 11) {
            return 48;
        } elseif ($this->constants['vehicle_age'] <= 12) {
            return 36;
        } elseif ($this->constants['vehicle_age'] <= 13) {
            return 24;
        } elseif ($this->constants['vehicle_age'] <= 14) {
            return 12;
        }

        return 0;
    }

    public function getActualTerm()
    {
        return min($this->getMaxAllowableTerm(), $this->inputs['term_requested']);
    }

    public function getLTV()
    {
        return ($this->getRetailValue() > 1000) ? $this->getNAF() / $this->getRetailValue() : 0;
    }

    public function getNAF()
    {
        return $this->getTotalActualFees() + $this->getActualBrokerFee() + $this->inputs['amount_required'];
    }

    public function getMaxAllowableLTV()
    {
        $rowRate = $this->getRatesRow();

        if ($rowRate == 1 && $this->inputs['vendor_type'] == 'Dealer') {
            return 1.40;
        } elseif (($rowRate == 1 && $this->inputs['vendor_type'] != 'Dealer')
            || $rowRate == 2
        ) {
            return 1.30;
        }

        return 1.10;
    }

    public function isPropertyOwner()
    {
        return in_array($this->inputs['residential_status'], ['Own Outright', 'Mortgage']) || $this->inputs['property_owner'] == 'Yes';
    }

    public function getResidualAmount()
    {
        return min($this->getMaxAllowableResidual(), $this->inputs['balloon_requested']);
    }

    public function getNegativeEquity()
    {
        if (empty($this->inputs['vehicle_purchase_price'])) {
            return 0;
        }

        return ($this->inputs['vehicle_purchase_price'] - $this->inputs['deposit'] - $this->inputs['trade_in_amount'] + $this->inputs['payout_amount']) / $this->inputs['vehicle_purchase_price'];
    }

    public function getMaxLend()
    {
        return ($this->getRatesRow() == 3) ? 50000 : 250000;
    }

    public function getChartRate()
    {
        $tier = 'Tier '.$this->getRatesRow();
        $age = $this->getRatesColumn();

        $result = DB::connection('quotes')->table('metro_consumer_base_rates')
            ->where('tier', $tier)
            ->where('age', $age)
            ->first();

        return ! (empty($result)) ? $result->rate + $this->rateAddOns() : 0;
    }

    public function rateAddOns(): float
    {
        $rateAddOn = 0.0;

        // Non Property Owner
        if (! $this->isPropertyOwner()) {
            if ($this->getRatesRow() == 1) {
                $rateAddOn += $this->constants['rate_add_ons']['Non property owner']['Tier 1'];
            } elseif ($this->getRatesRow() == 2) {
                $rateAddOn += $this->constants['rate_add_ons']['Non property owner']['Tier 2'];
            } else {
                $rateAddOn += $this->constants['rate_add_ons']['Non property owner']['Tier 3'];
            }
        }

        // Electric Vehicle
        if ($this->inputs['amount_required'] < 90000
            && $this->inputs['vehicle_condition'] === 'New'
            && $this->inputs['electric_vehicle'] === 'Full Electric') {
            $rateAddOn += $this->constants['rate_add_ons']['Electric Vehicle'];
        }

        return $rateAddOn;
    }

    public function getWritingRate()
    {
        return $this->getChartRate() - $this->getRateDiscount();
    }

    public function getBaseRate()
    {
        return $this->getChartRate() - 2;
    }

    public function getRates()
    {
        return [
            'actual' => [
                'base-rate' => (float) $this->getBaseRate(),
                'customer-rate' => (float) $this->getWritingRate(),
                'commission-inc-gst' => (float) $this->actualCommission() * 1.1,
            ],
            'base' => [
                'base-rate' => (float) $this->getBaseRate(),
                'customer-rate' => (float) $this->getBaseRate(),
                'commission-inc-gst' => (float) $this->baseRateCommission(),
            ],
            'max' => [
                'base-rate' => (float) $this->getBaseRate(),
                'customer-rate' => (float) ($this->inputs['asset_broker'] == 'Yes') ? $this->getChartRate() : $this->getChartRate() - 2,
                'commission-inc-gst' => (float) ($this->inputs['asset_broker'] == 'Yes') ? $this->maxRateCommission() * 1.1 : 0,
            ],
        ];
    }

    public function getMonthlyPayment($customerRate, $type)
    {
        $paymentTerms = ($this->inputs['payment_terms'] == 'In Arrears') ? 0 : 1;

        if ($type == 'actual') {
            if ($this->getResidualAmount() != 0) {
                return CommonHelper::pmt($customerRate / 12, $this->getActualTerm() - 1, $this->getNAF(), $this->getResidualAmount(), 0);
            }

            return CommonHelper::pmt($customerRate / 12, $this->getActualTerm(), $this->getNAF(), $this->getResidualAmount(), 0) + $this->constants['monthly_account_fee'];
        }

        return (($this->getResidualAmount() == 0)
            ? CommonHelper::pmt($customerRate / 12, $this->getActualTerm(), $this->getNAF(), $this->getResidualAmount(), 0)
            : CommonHelper::pmt($customerRate / 12, $this->getActualTerm() - 1, $this->getNAF(), $this->getResidualAmount(), 0)) + $this->constants['monthly_account_fee'];
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    public function getLenderFee()
    {
        return ($this->inputs['vendor_type'] == 'Dealer') ? 495 : 605;
    }

    public function getRatesColumn(): string
    {
        return match (true) {
            $this->inputs['vehicle_condition'] === 'New' => 'New',
            $this->constants['vehicle_age'] <= 2 => '0-2 years',
            $this->constants['vehicle_age'] <= 5 => '3-5 years',
            default => '6+',
        };
    }

    public function oversRate(): float
    {
        return $this->getRatesRow() === 1 ? .95 : .90;
    }

    private function getRetailValue()
    {
        return (data_get($this->inputs, 'vehicle_condition') == 'New')
            ? data_get($this->inputs, 'dealer_retail')
            : data_get($this->inputs, 'retail_value');
    }

    private function getRatesRow()
    {
        if (in_array($this->inputs['residential_status'], ['Boarding', 'Living With Parents'])) {
            return 3;
        } elseif ($this->inputs['credit_score_range'] > 749) {
            return 1;
        } elseif (($this->inputs['credit_score_range'] > 599 && $this->inputs['credit_score_range'] < 750) || $this->inputs['credit_score_range'] == 0) {
            return 2;
        }

        return 3;
    }

    private function getMaxAllowableResidual()
    {
        $actualTerm = $this->getActualTerm();

        if ($this->getRatesRow() != 3) {
            if ($actualTerm == 24) {
                return $this->getNAF() * .65;
            } elseif ($actualTerm == 36) {
                return $this->getNAF() * .55;
            } elseif ($actualTerm == 48) {
                return $this->getNAF() * .45;
            } elseif ($actualTerm == 60) {
                return $this->getNAF() * .35;
            }
        }

        return 0;
    }

    private function getRateDiscount()
    {
        if ($this->inputs['asset_broker'] == 'No' || $this->inputs['customer_discount_rate'] > 2) {
            return 2;
        }

        return $this->inputs['customer_discount_rate'];
    }

    private function commissionTermCalc()
    {
        return ($this->getActualTerm() > 60) ? 60 : $this->getActualTerm();
    }

    private function pvPaymentsMaxRate()
    {
        return CommonHelper::pv(($this->getBaseRate() / 100) / 12, min($this->commissionTermCalc(), 60), -$this->getMaxPayment(), 0, 0);
    }

    private function maxRateCommission()
    {
        return ($this->pvPaymentsMaxRate() - $this->getNAF()) * $this->oversRate();
    }

    private function getMaxPayment()
    {
        return CommonHelper::pmt($this->getChartRate() / 12, min($this->commissionTermCalc(), 60), $this->getNAF(), 0, 0);
    }

    private function pvPaymentsActual()
    {
        return CommonHelper::pv(($this->getBaseRate() / 100) / 12, min($this->commissionTermCalc(), 60), -$this->actualPayment(), 0, 0);
    }

    private function actualCommission()
    {
        return (round($this->pvPaymentsActual(), 2) - round($this->getNAF(), 2)) * $this->oversRate();
    }

    private function actualPayment()
    {
        return CommonHelper::pmt($this->getWritingRate() / 12, min($this->commissionTermCalc(), 60), $this->getNAF(), 0, 0);
    }

    private function pvPaymentsMin()
    {
        return CommonHelper::pv(($this->getBaseRate() / 100) / 12, min($this->commissionTermCalc(), 60), -$this->basePayment(), 0, 0);
    }

    private function baseRateCommission()
    {
        return ($this->pvPaymentsMin() - $this->getNAF()) * $this->oversRate();
    }

    private function basePayment()
    {
        return CommonHelper::pmt($this->getBaseRate() / 12, min($this->commissionTermCalc(), 60), $this->getNAF(), 0, 0);
    }

    private function getComparisonRatePMT()
    {
        $pv = -30000 - $this->getTotalActualFees();

        return CommonHelper::pmt($this->getRates()['actual']['customer-rate'] / 12, 60, -$pv, 0, 0) + $this->constants['monthly_account_fee'];
    }
}
