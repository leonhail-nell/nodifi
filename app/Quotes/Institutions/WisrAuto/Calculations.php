<?php

namespace App\Quotes\Institutions\WisrAuto;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Calculations
{
    const minimum_broker_fee = 0;

    const max_allowable_residual = 0;

    const monthly_account_fee = 10;

    const ppsr = 10.00;

    const lender_fee = 525;

    const DEFAULT_DISCOUNT_RATE = 2.0;

    public $total_actual_fee;

    public $actual_term;

    public $residual_amount;

    public $actual_broker_fee;

    public $naf;

    public $earn_rates;

    public $base_rate;

    protected $inputs;

    protected $constants;

    protected $vehicle_age;

    protected $lender_fee;

    protected $max_earn_rate;

    protected $rates;

    protected $writing_rate;

    protected $is_asset_broker;

    protected $max_lend;

    protected $input;

    protected $payment_terms;

    public function __construct($inputs, $constants)
    {
        $this->input = $inputs;
        $this->constants = $constants;
        $this->payment_terms = $this->getPaymentTerms();
        $this->vehicle_age = InputHelper::getVehicleAge($this->input);
        $this->lender_fee = $this->getLenderFee();
        $this->total_actual_fee = $this->getTotalActualFees();
        $this->residual_amount = $this->getActualResidualAmount();
        $this->actual_term = $this->getActualTerm();
        $this->actual_broker_fee = $this->getActualBrokerFee();
        $this->naf = $this->getNAF();
        $this->earn_rates = $this->getEarnRates(); // column D
        $this->max_earn_rate = $this->getMaxEarnRate();
        $this->rates = $this->getRates(); // column C
        $this->is_asset_broker = InputHelper::isAssetBroker($this->input);
        $this->writing_rate = $this->getWritingRate();
        $this->base_rate = $this->getBaseRate();

        if (! Cache::has('WisrAutoBaseRatesTable')) {
            Cache::put(
                'WisrAutoBaseRatesTable',
                DB::connection('quotes')->table('wisrauto_base_rates')->get(),
                120
            );
        }
    }

    public function getWisrAutoBaseRatesTable()
    {
        return collect(Cache::get('WisrAutoBaseRatesTable', function () {
            DB::connection('quotes')->table('wisrauto_base_rates')->get();
        }));
    }

    public function getPrivateSaleFee()
    {
        return ($this->input['vendor_type'] == 'Dealer') ? 0 : 50;
    }

    public function getLenderFee()
    {
        if ($this->input['amount_required'] < 30000) {
            return 560;
        }

        if ($this->input['amount_required'] < 60000) {
            return 670;
        }

        return 780;
    }

    public function getTotalActualFees()
    {
        return (float) $this->getPrivateSaleFee() +
        (float) $this->getLenderFee() +
        (float) self::ppsr;
    }

    public function getInitialAcceptableTerm()
    {
        if ($this->input['term_requested'] == 84) {
            return 84;
        } elseif ($this->input['term_requested'] >= 60) {
            return 60;
        }

        return 36;
    }

    public function getInitialAllowableTermAge()
    {
        if ($this->input['credit_score_range'] > 640) {
            if ($this->vehicle_age <= 13) {
                return 84;
            } elseif ($this->vehicle_age <= 15) {
                return 60;
            } elseif ($this->vehicle_age <= 17) {
                return 36;
            }
        }

        if ($this->vehicle_age <= 8) {
            return 84;
        } elseif ($this->vehicle_age <= 10) {
            return 60;
        } elseif ($this->vehicle_age <= 12) {
            return 36;
        }

        return 0;
    }

    public function getActualTerm()
    {
        return min($this->getInitialAcceptableTerm(), $this->getInitialAllowableTermAge());
    }

    public function getMaximumBrokerFee()
    {
        return ($this->input['amount_required'] >= 20000) ? 2000 : 990;
    }

    public function getActualBrokerFee()
    {
        return min($this->getMaximumBrokerFee(), $this->input['requested_broker_fee']);
    }

    public function getActualResidualAmount()
    {
        return min(self::max_allowable_residual, $this->input['balloon_requested']);
    }

    public function getNAF()
    {
        $rate = (float) $this->input['amount_required'] + (float) $this->total_actual_fee + (float) $this->actual_broker_fee;

        return $rate;
    }

    public function getLTVofRRP()
    {
        // added checking if dealer retail value is set (nvic fills this)
        $this->input['dealer_retail'] = isset($this->input['dealer_retail']) ? $this->input['dealer_retail'] : 0;

        if ($this->input['dealer_retail'] < 1000) {
            return 0;
        } else {
            $rate = ($this->naf / $this->input['dealer_retail']) * 100;

            return number_format((float) $rate, 2, '.', '');
        }
    }

    public function getLTVofRetail()
    {
        if ($this->input['retail_value'] < 1000) {
            return 0;
        } else {
            $rate = ($this->naf / $this->input['retail_value']) * 100;

            return number_format((float) $rate, 2, '.', '');
        }
    }

    public function getLTVApplicable()
    {
        if ($this->input['vehicle_condition'] == 'New') {
            return $this->getLTVofRRP();
        } else {
            return $this->getLTVofRetail();
        }
    }

    public function getMaxAllowableLTV()
    {
        if ($this->input['credit_score_range'] > 640) {
            $ltvBasedCreditScore = 180;
        } elseif ($this->input['credit_score_range'] < 640 || $this->input['credit_score_range'] == 0) {
            $ltvBasedCreditScore = 150;
        } else {
            $ltvBasedCreditScore = 0;
        }

        if (($ageOfEOT = $this->ageEOT()) < 12) {
            $ltvBasedAgeAsset = 180;
        } elseif (($ageOfEOT > 11) && ($ageOfEOT <= 15)) {
            $ltvBasedAgeAsset = 130;
        } else {
            $ltvBasedAgeAsset = 120;
        }

        if ($this->input['amount_required'] > 80000) {
            $ltvBasedLoanAmount = 130;
        } else {
            $ltvBasedLoanAmount = 180;
        }

        return min($ltvBasedCreditScore, $ltvBasedAgeAsset, $ltvBasedLoanAmount);
    }

    public function getRateRow()
    {
        $credit_score_range = ($this->input['credit_score_range'] ?? 0) ?: 0;

        if ($this->getRateChart() == 'Home Owner' && ($credit_score_range >= 450 || $credit_score_range == 0)) {
            return '450';
        } elseif ($credit_score_range >= 835) {
            return '835';
        } elseif ($credit_score_range >= 730) {
            return '730';
        } elseif ($credit_score_range >= 640) {
            return '640';
        } elseif ($credit_score_range == 0 || $credit_score_range >= 540) {
            return '540';
        } elseif ($credit_score_range >= 450) {
            return '450';
        }

        return '540';
    }

    /*
    * Waiting for chris to update
    */

    public function getRateColumn()
    {
        if ($this->vehicle_age >= 8) {
            return '8-12yrs';
        } elseif ($this->vehicle_age >= 5) {
            return '5-7yrs';
        } elseif ($this->vehicle_age >= 2) {
            return '2-4yrs';
        } else {
            return '0-1yrs';
        }
    }

    public function getRateChart()
    {
        if (in_array($this->input['residential_status'], ['Mortgage', 'Own Outright'])
                || $this->input['property_owner'] === 'Yes') {
            return 'Home Owner';
        }

        if (in_array($this->input['residential_status'], ['Renter Agent', 'Renter Private'])) {
            return 'Renters';
        }

        return 'Boarder or Living at Home';
    }

    public function getMaxEarnRate()
    {
        $rateRow = DB::connection('quotes')->table('wisrauto_base_rates')->where([
            'category' => $this->getRateChart(),
            'comprehensive' => $this->getRateRow(),
            'age' => $this->getRateColumn(),
        ])->first();

        $this->max_lend = data_get($rateRow, 'max_lend', 0);

        return data_get($rateRow, 'rate') ?: 0;
    }

    public function getEarnRates()
    {
        $broker_loading_rates = $this->getBrokerageLoadingRates();
        $earn_rates = [];
        $naf_before_fees = $this->input['amount_required'];

        foreach ($broker_loading_rates as $index => $value) {
            $rate = ($naf_before_fees * $value) / 100;
            $earn_rates[] = number_format((float) $rate, 2, '.', '');
        }

        return $earn_rates;
    }

    public function getMergedRates()
    {
        $arr = [];
        $rates = $this->getRates();
        $earn = $this->getEarnRates();
        $x = 0;

        foreach ($rates as $key => $value) {
            $arr[] = ['rate' => $rates[$key], 'earn' => $earn[$x]];
            $x++;
        }

        return $arr;
    }

    public function getRates()
    {
        $rate = $this->max_earn_rate;
        $arr = [$rate];

        for ($i = 0; $i < 8; $i++) {
            $rate = $rate - 0.25;
            array_push($arr, $rate);
        }

        return array_reverse($arr);
    }

    public function getBaseRate()
    {
        return (! $this->is_asset_broker) ? $this->writing_rate : $this->getCardedRate() - 2;
    }

    public function getWritingRate()
    {
        return $this->getRequestedRate();
    }

    public function getMaxBrokerage()
    {
        return ($this->input['credit_score_range'] > 834 || $this->actual_term === 36) ? 0.05 : 0.04;
    }

    public function getMaxBrokerageIncGST()
    {
        return $this->input['amount_required'] * $this->getMaxBrokerage();
    }

    public function getActualBrokerageInc()
    {
        return $this->getMaxBrokerageIncGST() * $this->getCommissionRate();
    }

    public function getCardedRate()
    {
        return $this->max_earn_rate + $this->getRateLoadings();
    }

    public function getDiscountApplied(): float
    {
        if (! InputHelper::isAssetBroker($this->input)) {
            return 2.0;
        }

        return (float) ($this->input['customer_discount_rate'] > 2) ? self::DEFAULT_DISCOUNT_RATE : $this->input['customer_discount_rate'];
    }

    public function getCommissionRate()
    {
        return (100 - (($this->getDiscountApplied() / 2) * 100)) / 100;
    }

    public function getRateLoadings()
    {
        $rate = [];

        // Electric Vehicle Disount
        $rate['Electric Vehicle Disount'] = (in_array(data_get($this->input, 'electric_vehicle'), ['Full Electric', 'Plug-in Hybrid'])) ? -.5 : 0;

        // 7 year term
        $rate['7 year term'] = 0;

        // Caravan Discount
        $rate['Caravan Discount'] = (in_array($this->input['sub_asset_type'], ['Caravan', 'Camper Trailer'])) ? -.5 : 0;

        return array_sum($rate);
    }

    public function getCustomerRate($category)
    {
        switch ($category) {
            case 'actual':
                return $this->writing_rate;

            case 'base':
                return (! $this->is_asset_broker) ? $this->writing_rate : $this->getCardedRate() - 2;

            case 'max':
                return (! $this->is_asset_broker) ? $this->writing_rate : $this->getCardedRate();

            default:
                return 0;
        }
    }

    public function getMonthlyAccountFee()
    {
        return self::monthly_account_fee;
    }

    public function getMonthlyPayment($rate)
    {
        $nper = $this->actual_term;
        $pv = $this->naf;
        $fv = ($this->residual_amount) ? $this->residual_amount : 0;
        $fee = self::monthly_account_fee;

        return CommonHelper::pmt($rate / 12, $nper, $pv, $fv, $this->payment_terms) + $fee;
    }

    public function getCommissionIncGST($category)
    {
        switch ($category) {
            case 'actual':
                return $this->getActualBrokerageInc();

            case 'base':
                return (! $this->is_asset_broker) ? $this->getActualBrokerageInc() : 0;

            case 'max':
                return (! $this->is_asset_broker) ? $this->getActualBrokerageInc() : $this->getMaxBrokerageIncGST();

            default:
                return 0;
        }
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    public function ageEOT()
    {
        return $this->vehicle_age + ($this->actual_term / 12);
    }

    public function getMaxLend()
    {
        if ($this->input['client_age'] > 0 && $this->input['client_age'] < 26) {
            return 35000;
        } elseif ($this->input['credit_score_range'] > 640) {
            return 150000;
        }

        return 65000;
    }

    private function getBrokerageLoadingRates()
    {
        return [0.00, 0.50, 1.00, 1.50, 2.00, 2.50, 3.00, 3.50, 4.00];
    }

    private function getRequestedRate()
    {
        return $this->getCardedRate() - (($this->input['asset_broker'] === 'Yes') ? $this->getDiscountApplied() : self::DEFAULT_DISCOUNT_RATE);
    }

    private function getPaymentTerms()
    {
        return CommonHelper::getPaymentTermsType($this->input['payment_terms']);
    }

    private function getComparisonRatePMT()
    {
        $pv = -30000 - $this->total_actual_fee;

        return CommonHelper::pmt($this->getCustomerRate('actual') / 12, 60, -$pv, 0, 0) + $this->getMonthlyAccountFee();
    }
}
