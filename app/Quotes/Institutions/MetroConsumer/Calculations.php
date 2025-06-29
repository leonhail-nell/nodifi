<?php

namespace App\Quotes\Institutions\MetroConsumer;

use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Quotes\Data\Input;
use App\Quotes\Helpers\Common as CommonHelper;
use Illuminate\Support\Facades\DB;

class Calculations implements Definitions
{
    public function __construct(protected Input $input) {}

    public function getActualBrokerFee()
    {
        return min(static::MAX_BROKER_FEE, $this->input['requested_broker_fee']);
    }

    public function getTotalActualFees()
    {
        return $this->getLenderFee() + static::PPSR;
    }

    // year of vehicle
    public function getMaxAllowableTerm()
    {
        $age = $this->input->securityAge();

        if ($age <= 8) {
            return 84;
        } elseif ($age <= 9) {
            return 72;
        } elseif ($age <= 10) {
            return 60;
        } elseif ($age <= 11) {
            return 48;
        } elseif ($age <= 12) {
            return 36;
        } elseif ($age <= 13) {
            return 24;
        } elseif ($age <= 14) {
            return 12;
        }

        return 0;
    }

    public function getActualTerm()
    {
        return min($this->getMaxAllowableTerm(), $this->input['term_requested']);
    }

    public function getLTV()
    {
        return ($this->getRetailValue() > 1000) ? $this->getNAF() / $this->getRetailValue() : 0;
    }

    public function getNAF()
    {
        $actualBrokerFee = $this->getActualBrokerFee();

        $naf = $this->getTotalActualFees() + $actualBrokerFee + $this->input['amount_required'];
        $brokerFee = $actualBrokerFee / 11;
        $discountedBrokerFee = ($actualBrokerFee / 11) * .25;

        return $naf - ($brokerFee + $discountedBrokerFee);
    }

    public function getMaxAllowableLTV()
    {
        $rowRate = $this->getRatesRow();

        if ($rowRate == 1 && $this->input['vendor_type'] == 'Dealer') {
            return 1.40;
        } elseif (($rowRate == 1 && $this->input['vendor_type'] != 'Dealer')
            || $rowRate == 2
        ) {
            return 1.30;
        }

        return 1.10;
    }

    public function getResidualAmount()
    {
        return min($this->getMaxAllowableResidual(), $this->input['balloon_requested']);
    }

    public function getNegativeEquity()
    {
        if (empty($this->input['vehicle_purchase_price'])) {
            return 0;
        }

        return ($this->input['vehicle_purchase_price'] - $this->input['deposit'] - $this->input['trade_in_amount'] + $this->input['payout_amount']) / $this->input['vehicle_purchase_price'];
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
        if (! $this->input->isPropertyOwner()) {
            if ($this->getRatesRow() == 1) {
                $rateAddOn += static::RATE_ADD_ONS['Non property owner']['Tier 1'];
            } elseif ($this->getRatesRow() == 2) {
                $rateAddOn += static::RATE_ADD_ONS['Non property owner']['Tier 2'];
            } else {
                $rateAddOn += static::RATE_ADD_ONS['Non property owner']['Tier 3'];
            }
        }

        // Electric Vehicle
        if ($this->input['amount_required'] < 90000
            && $this->input['vehicle_condition'] === 'New'
            && $this->input['electric_vehicle'] === 'Full Electric') {
            $rateAddOn += static::RATE_ADD_ONS['Electric Vehicle'];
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
                'customer-rate' => (float) $this->input->isAssetBroker() ? $this->getChartRate() : $this->getChartRate() - 2,
                'commission-inc-gst' => (float) $this->input->isAssetBroker() ? $this->maxRateCommission() * 1.1 : 0,
            ],
        ];
    }

    public function getMonthlyPayment($customerRate, $type)
    {
        $paymentTerms = ($this->input['payment_terms'] == 'In Arrears') ? 0 : 1;

        if ($type == 'actual') {
            if ($this->getResidualAmount() != 0) {
                return CommonHelper::pmt($customerRate / 12, $this->getActualTerm() - 1, $this->getNAF(), $this->getResidualAmount(), 0);
            }

            return CommonHelper::pmt($customerRate / 12, $this->getActualTerm(), $this->getNAF(), $this->getResidualAmount(), 0) + static::MONTHLY_ACCOUNT_FEE;
        }

        return (($this->getResidualAmount() == 0)
            ? CommonHelper::pmt($customerRate / 12, $this->getActualTerm(), $this->getNAF(), $this->getResidualAmount(), 0)
            : CommonHelper::pmt($customerRate / 12, $this->getActualTerm() - 1, $this->getNAF(), $this->getResidualAmount(), 0)) + static::MONTHLY_ACCOUNT_FEE;
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    public function getLenderFee()
    {
        return ($this->input['vendor_type'] == 'Dealer') ? 495 : 605;
    }

    public function getRatesColumn(): string
    {
        $age = $this->input->securityAge();

        return match (true) {
            $this->input['vehicle_condition'] === 'New' => 'New',
            $age <= 2 => '0-2 years',
            $age <= 5 => '3-5 years',
            default => '6+',
        };
    }

    private function getRetailValue()
    {
        return (data_get($this->input, 'vehicle_condition') == 'New')
            ? data_get($this->input, 'dealer_retail')
            : data_get($this->input, 'retail_value');
    }

    private function getRatesRow()
    {
        if (in_array($this->input->residentialStatus, [
            ResidentialSituation::boarder(),
            ResidentialSituation::livingWithParents(),
        ])) {
            return 3;
        } elseif ($this->input['credit_score_range'] > 749) {
            return 1;
        } elseif (($this->input['credit_score_range'] > 599 && $this->input['credit_score_range'] < 750) || $this->input['credit_score_range'] == 0) {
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
        if (! $this->input->isAssetBroker() || $this->input['customer_discount_rate'] > 2) {
            return 2;
        }

        return $this->input['customer_discount_rate'];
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
        return ($this->pvPaymentsMaxRate() - $this->getNAF()) * self::OVERS_RATE;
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
        return (round($this->pvPaymentsActual(), 2) - round($this->getNAF(), 2)) * self::OVERS_RATE;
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
        return ($this->pvPaymentsMin() - $this->getNAF()) * self::OVERS_RATE;
    }

    private function basePayment()
    {
        return CommonHelper::pmt($this->getBaseRate() / 12, min($this->commissionTermCalc(), 60), $this->getNAF(), 0, 0);
    }

    private function getComparisonRatePMT()
    {
        $pv = -30000 - $this->getTotalActualFees();

        return CommonHelper::pmt($this->getRates()['actual']['customer-rate'] / 12, 60, -$pv, 0, 0) + static::MONTHLY_ACCOUNT_FEE;
    }
}
