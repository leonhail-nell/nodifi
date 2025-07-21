<?php

namespace App\Quotes\Institutions\MetroConsumer;

use App\Quotes\Data\Input;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Institutions\MetroConsumer\Enums\Category;
use App\Quotes\Institutions\MetroConsumer\Enums\VehicleAgeRange;
use App\Quotes\Models\Rates\MetroConsumerBaseRate;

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

        return $naf - $brokerFee + $discountedBrokerFee;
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
        return ($this->getRatesRow() === 3) ? 50000 : 250000;
    }

    public function getChartRate(): float
    {
        $rate = MetroConsumerBaseRate::where([
            'category' => $this->category(),
            'tier' => 'Tier '.$this->getRatesRow(),
            'age' => $this->vehicleAgeRange(),
        ])->value('rate') ?: 0;

        return $rate > 0 ? $rate + $this->rateAddOns() : 0.0;
    }

    public function rateAddOns(): float
    {
        return ($this->input['amount_required'] < 90000
            && $this->input['vehicle_condition'] === 'New'
            && $this->input['electric_vehicle'] === 'Full Electric')
                ? static::RATE_ADD_ONS['Electric Vehicle']
                : 0.0;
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
        $residual = $this->getResidualAmount();
        $term = $this->getActualTerm();
        $naf = $this->getNAF();
        $ratePerMonth = $customerRate / 12;
        $adjustedTerm = ($residual != 0) ? $term - 1 : $term;

        $basePayment = CommonHelper::pmt($ratePerMonth, $adjustedTerm, $naf, $residual, 0);

        return $basePayment + static::MONTHLY_ACCOUNT_FEE;
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    public function getLenderFee()
    {
        return ($this->input['vendor_type'] == 'Dealer') ? 495 : 605;
    }

    public function vehicleAgeRange(): VehicleAgeRange
    {
        $age = $this->input->securityAge();

        return match (true) {
            $this->input->vehicleCondition?->isNew() => VehicleAgeRange::New,
            $age <= 2 => VehicleAgeRange::ZeroToTwoYears,
            $age <= 5 => VehicleAgeRange::ThreeToFiveYears,
            default => VehicleAgeRange::SixPlusYears,
        };
    }

    private function category(): Category
    {
        return $this->input->isPropertyOwner()
            ? Category::AssetBackedRates
            : Category::NonAssetBackedRates;
    }

    private function getRetailValue()
    {
        return (data_get($this->input, 'vehicle_condition') == 'New')
            ? data_get($this->input, 'dealer_retail')
            : data_get($this->input, 'retail_value');
    }

    private function getRatesRow(): int
    {
        $creditScore = $this->input->creditScoreRange;

        return match (true) {
            $this->input->isPropertyOwner() => 1,
            $this->input->isLivingWithOthers() => 3,
            $creditScore > 749 => 1,
            $creditScore >= 600 || $creditScore === 0 => 2,
            default => 3,
        };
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
