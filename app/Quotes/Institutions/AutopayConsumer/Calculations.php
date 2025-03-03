<?php

namespace App\Quotes\Institutions\AutopayConsumer;

use App\Quotes\Helpers\Common as CommonHelper;
use Illuminate\Support\Facades\DB;

class Calculations
{
    protected $inputs;

    protected $constants;

    protected $actualBrokerFee;

    protected $naf;

    protected $actualTerm;

    protected $maxBrokerage;

    public function __construct($inputs, $constants)
    {
        $this->inputs = $inputs;
        $this->constants = $constants;
        $this->actualBrokerFee = $this->getActualBrokerFee();
        $this->naf = $this->getNaf();
        $this->actualTerm = $this->getActualTerm();
        $this->maxBrokerage = $this->getMaxBrokerage();
    }

    public function getTotalActualFees()
    {
        return $this->actualBrokerFee + $this->lenderFee();
    }

    public function lenderFee()
    {
        if ($this->actualBrokerFee >= 550) {
            return 550;
        } elseif ($this->actualBrokerFee < 550 && $this->actualBrokerFee >= 350) {
            return $this->actualBrokerFee;
        }

        return 350;
    }

    public function getActualBrokerFee()
    {
        return min($this->constants['maximum_broker_fee'], $this->inputs['requested_broker_fee']);
    }

    public function getNafBeforeFees()
    {
        return $this->inputs['amount_required'];
    }

    public function getNaf()
    {
        return $this->getTotalActualFees() + $this->getNafBeforeFees();
    }

    public function getMaxTerm()
    {
        if ($this->constants['vehicle_age'] <= 13) {
            return 84;
        } elseif ($this->constants['vehicle_age'] == 14) {
            return 72;
        } elseif ($this->constants['vehicle_age'] <= 15) {
            return 60;
        } elseif ($this->constants['vehicle_age'] <= 16) {
            return 48;
        } elseif ($this->constants['vehicle_age'] <= 17) {
            return 36;
        }

        return 0;
    }

    public function getActualTerm()
    {
        return min(
            max($this->constants['minimum_term'], $this->inputs['term_requested']),
            $this->getMaxTerm()
        );
    }

    public function getActualAgeEOT()
    {
        return $this->constants['vehicle_age'] + ($this->actualTerm / 12);
    }

    public function getMaxLend()
    {
        $maxLend = [];

        $maxLend['age'] = 150000;

        if ($this->constants['client_age'] < 22) {
            $maxLend['age'] = 20000;
        } elseif ($this->constants['client_age'] < 26) {
            $maxLend['age'] = 50000;
        }

        $maxLend['creditScore'] = 150000;

        if ($this->inputs['credit_score_range'] < 650) {
            $maxLend['creditScore'] = 50000;
        } elseif ($this->inputs['credit_score_range'] >= 650 && $this->inputs['credit_score_range'] < 750) {
            $maxLend['creditScore'] = 75000;
        }

        $maxLend['propOwner'] = 150000;

        if ($this->inputs['property_owner'] === 'No') {
            $maxLend['propOwner'] = 100000;
        }

        $maxLend['ageVehicle'] = 100000;

        if ($this->getActualAgeEOT() <= 10) {
            $maxLend['ageVehicle'] = 150000;
        }

        $maxLend['employment'] = 100000;

        if ($this->inputs['term_current_employment'] == 0 || $this->inputs['term_current_employment'] >= 24) {
            $maxLend['employment'] = 150000;
        }

        return min($maxLend);
    }

    public function getRetailValue()
    {
        return ($this->inputs['vehicle_condition'] == 'New') ? $this->inputs['dealer_retail'] : $this->inputs['retail_value'];
    }

    public function getLtvOffRetail()
    {
        $retail = $this->getRetailValue();

        return ($retail < 1000) ? 0 : $this->naf / $retail;
    }

    public function getMaxBrokerage()
    {
        return ($this->naf * 5) / 100;
    }

    public function getBrokerageWithDiscount()
    {
        return $this->maxBrokerage - $this->getDiscountBrokerageBy();
    }

    public function getMaxRate()
    {
        return $this->getRate() + $this->rateLoadings() + 2;
    }

    public function getBaseRate()
    {
        return $this->getMaxRate() - 2;
    }

    public function getMonthlyPayment($rate)
    {
        return round(CommonHelper::pmt($rate / 12, $this->actualTerm, $this->naf, $this->getActualResidualAmount(),
            CommonHelper::getPaymentTermsType($this->inputs['payment_terms'])) + $this->constants['monthly_account_fee'], 2);
    }

    public function getWritingRateAfterDiscount()
    {
        return $this->getMaxRate() - $this->getDiscount();
    }

    public function getActualResidualAmount()
    {
        return min($this->getMaxAllowableResidual(), $this->inputs['balloon_requested']);
    }

    private function getRateColumn()
    {
        $ltvRetail = $this->getLtvOffRetail() * 100;

        if ($ltvRetail < 2) {
            return '>90%-110%';
        } elseif ($ltvRetail <= 90) {
            return '<=90%';
        } elseif ($ltvRetail > 90 && $ltvRetail <= 110) {
            return '>90%-110%';
        }

        return '>110%-130%';
    }

    private function getRateRow()
    {
        if ($this->inputs['vehicle_condition'] === 'New') {
            return 'New';
        } elseif ($this->constants['vehicle_age'] <= 5) {
            return '0-5';
        } elseif ($this->constants['vehicle_age'] <= 9) {
            return '0-9';
        }

        return '10+';
    }

    private function getCreditScoreSearch()
    {
        $creditScore = $this->inputs['credit_score_range'];

        if ($creditScore >= 850) {
            return '850+';
        } elseif ($creditScore >= 750 && $creditScore < 850) {
            return '750-849';
        } elseif ($creditScore >= 650 && $creditScore < 750) {
            return '650-749';
        } elseif ($creditScore >= 550 && $creditScore < 650) {
            return '550-649';
        }

        return '650-749';
    }

    private function getRate()
    {
        $result = DB::connection('quotes')->table('autopay_base_rates')
            ->where('credit_score', $this->getCreditScoreSearch())
            ->where('age', $this->getRateRow())
            ->where('lvr', $this->getRateColumn())
            ->first();

        if (! empty($result)) {
            return $result->rate;
        }

        return 0;
    }

    private function getDiscount()
    {
        $discount = $this->inputs['customer_discount_rate'];

        if ($discount >= 2 || $this->inputs['asset_broker'] == 'No') {
            return 2;
        } elseif ($discount >= 1.6) {
            return 1.6;
        } elseif ($discount >= 1.2) {
            return 1.2;
        } elseif ($discount >= 0.8) {
            return 0.8;
        } elseif ($discount >= 0.4) {
            return 0.4;
        }

        return 0;
    }

    private function getDiscountPercentage()
    {
        return $this->getDiscount() * 50;
    }

    private function getDiscountBrokerageBy()
    {
        return ($this->getDiscountPercentage() * $this->maxBrokerage) / 100;
    }

    private function isPropertyOwner()
    {
        return $this->inputs['residential_status'] === 'Mortgage'
            || $this->inputs['residential_status'] === 'Own Outright'
            || $this->inputs['property_owner'] === 'Yes';
    }

    private function rateLoadings()
    {
        $ageOfVehicle = 0;

        if ($this->getActualAgeEOT() > 15) {
            $ageOfVehicle = 1.5;
        }

        $nonPropertyOwner = 0;

        if (! $this->isPropertyOwner()) {
            $nonPropertyOwner = 1.25;
        }

        $fullElectric = 0;

        if ($this->inputs['electric_vehicle'] === 'Full Electric') {
            $fullElectric = -1.00;
        }

        return $ageOfVehicle + $nonPropertyOwner + $fullElectric;
    }

    private function getBalloonColumn()
    {
        return $this->actualTerm / 12;
    }

    private function getBalloonRow()
    {
        $vehicleAge = $this->constants['vehicle_age'];

        if ($this->inputs['vehicle_condition'] === 'New') {
            return 'New';
        } elseif ($vehicleAge <= 3) {
            return '0-3';
        } elseif ($vehicleAge >= 8) {
            return '8+';
        }

        return $vehicleAge;
    }

    private function getBalloon()
    {
        $result = DB::connection('quotes')->table('autopay_allowable_residuals')
            ->where('years', $this->getBalloonColumn())
            ->where('age', $this->getBalloonRow())
            ->first();

        if (! empty($result)) {
            return $result->rate;
        }

        return 0;
    }

    private function getMaxAllowableResidual()
    {
        return ($this->getBalloon() * $this->naf) / 100;
    }
}
