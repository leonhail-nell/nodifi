<?php

namespace App\Quotes\Institutions\AutopayCommercial;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Models\Rates\AutopayBaseRate;
use Illuminate\Support\Facades\DB;

class Calculations
{
    const RATE_LOADINGS = [
        'Age of Vehicle' => 1.5,
        'Non property owner' => 1.5,
        'Full Electric' => -1.0,
    ];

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

    public function isSelfDeclaration()
    {
        return (in_array($this->inputs['residential_status'], ['Mortgage', 'Own Outright']) || $this->inputs['property_owner'] === 'Yes')
            && $this->inputs['abn_registered_term'] >= 2
            && $this->inputs['credit_score_range'] >= 650;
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

        if ($this->constants['client_age'] > 0 && $this->constants['client_age'] < 22) {
            $maxLend['age'] = 20000;
        } elseif ($this->constants['client_age'] > 0 && $this->constants['client_age'] < 26) {
            $maxLend['age'] = 50000;
        }

        $maxLend['creditScore'] = 150000;

        if ($this->inputs['credit_score_range'] > 0 && $this->inputs['credit_score_range'] < 650) {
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

        $maxLend['abnAndGSTMaxLend'] = 100000;

        if ($this->inputs['abn_registered_term'] >= 2 && $this->inputs['gst_registered_term'] >= 2) {
            $maxLend['abnAndGSTMaxLend'] = 150000;
        }

        $maxLend['incomeVerification'] = 150000;

        if ($this->inputs['business_income_verification_method'] === 'Self Declaration') {
            $maxLend['incomeVerification'] = 100000;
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

    public function getMaxRate()
    {
        return round($this->getBaseRate() + 2, 2);
    }

    public function getBaseRate()
    {
        return $this->getRate() + $this->rateLoadings();
    }

    public function getMonthlyPayment($rate)
    {
        return round(CommonHelper::pmt($rate / 12, $this->actualTerm, $this->naf, $this->getActualResidualAmount(), 0)
        + $this->constants['monthly_account_fee'], 2);
    }

    public function getActualResidualAmount()
    {
        return min($this->getMaxAllowableResidual(), $this->inputs['balloon_requested']);
    }

    public function getActualRateWithBrokerage()
    {
        return $this->getBaseRate() + $this->getActualRateAddOn();
    }

    public function getCommissionIncGST()
    {
        return ! empty($this->inputs['requested_writing_rate']) ? $this->getBrokerageAmount() : $this->getBrokerage();
    }

    public function getCustomerRate()
    {
        $customerRate = ! empty($this->inputs['requested_writing_rate']) ? $this->getActualRateWithBrokerage() : $this->getCustomerRateAsPercentage();

        return round($customerRate ?: 0, 2);
    }

    public function rateLoadings(): float
    {
        return array_sum([
            'Age of Vehicle' => ($this->getActualAgeEOT() > 15)
                ? self::RATE_LOADINGS['Age of Vehicle']
                : 0.0,
            'Non property owner' => (! $this->isPropertyOwner())
                ? self::RATE_LOADINGS['Non property owner']
                : 0.0,
            'Full Electric' => ($this->inputs['electric_vehicle'] === 'Full Electric')
                ? self::RATE_LOADINGS['Full Electric']
                : 0.0,
        ]);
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
        return AutopayBaseRate::commercial()
            ->where([
                'credit_score' => $this->getCreditScoreSearch(),
                'age' => $this->getRateRow(),
                'lvr' => $this->getRateColumn(),
            ])->value('rate') ?: 0;
    }

    private function isPropertyOwner()
    {
        return $this->inputs['residential_status'] === 'Mortgage'
            || $this->inputs['residential_status'] === 'Own Outright'
            || $this->inputs['property_owner'] === 'Yes';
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

    private function getRequestedRateAddOn()
    {
        return $this->inputs['requested_writing_rate'] - $this->getBaseRate();
    }

    private function getActualRateAddOn()
    {
        $addOn = $this->getRequestedRateAddOn();

        if ($addOn < 0.4) {
            return 0;
        } elseif ($addOn < 0.8) {
            return 0.4;
        } elseif ($addOn < 1.2) {
            return 0.8;
        } elseif ($addOn < 1.6) {
            return 1.2;
        } elseif ($addOn < 2) {
            return 1.6;
        } elseif ($addOn >= 2) {
            return 2;
        }

        return 0;
    }

    private function getBrokerageAmount()
    {
        return (($this->maxBrokerage * $this->getActualRateAddOn()) * 50) / 100;
    }

    private function getAdjustedRequested()
    {
        if (! InputHelper::checkInputValue($this->inputs, 'brokerage_amount')) {
            return 0;
        }
        $requested = (($this->inputs['brokerage_amount'] * 1.1) / $this->inputs['amount_required']) * 100;

        if ($requested > 5) {
            return 5;
        } elseif ($requested > 4) {
            return 4;
        } elseif ($requested > 3) {
            return 3;
        } elseif ($requested > 2) {
            return 2;
        } elseif ($requested > 1) {
            return 1;
        }

        return 0;
    }

    private function getActual()
    {
        return min(5, $this->getAdjustedRequested());
    }

    private function getBrokerage()
    {
        return ($this->naf * $this->getActual()) / 100;
    }

    private function getRateAddOn()
    {
        $actual = $this->getActual();

        if ($actual == 1) {
            return 0.4;
        } elseif ($actual == 2) {
            return 0.8;
        } elseif ($actual == 3) {
            return 1.2;
        } elseif ($actual == 4) {
            return 1.6;
        } elseif ($actual == 5) {
            return 2;
        }

        return 0;
    }

    private function getLenderRate()
    {
        return $this->getBaseRate();
    }

    private function getCustomerRateAsPercentage()
    {
        return $this->getRateAddOn() + $this->getLenderRate();
    }
}
