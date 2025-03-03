<?php

namespace App\Quotes\Institutions\Morris;

use AllowDynamicProperties;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use Illuminate\Support\Facades\DB;

#[AllowDynamicProperties]
class Calculations
{
    protected $input;

    protected $constant;

    protected $vehicle_age;

    protected $product;

    protected $lender_fee;

    protected $total_actual_fees;

    protected $payment_terms;

    protected $actual_term;

    protected $naf;

    protected $residual_amount;

    public function __construct($input, $constant)
    {
        $this->input = $input;
        $this->constant = $constant;

        $this->vehicle_age = InputHelper::getVehicleAge($this->input);
        $this->product = $this->getProductTable();
        $this->lender_fee = $this->getLenderFee();
        $this->total_actual_fees = $this->getTotalActualFees();
        $this->payment_terms = $this->getPaymentTerms();
        $this->actual_term = $this->getActualTerm();

        $this->naf = $this->getNAF();
        $this->residual_amount = $this->getActualResidualAmount();
    }

    public function getPaymentTerms()
    {
        return ($this->input['payment_terms'] == 'In Arrears') ? 0 : 1;
    }

    public function getTotalActualFees()
    {
        return $this->lender_fee + $this->constant['ppsr'];
    }

    public function getActualBrokerFee()
    {
        return min($this->constant['maximum_broker_fee'], $this->input['requested_broker_fee']);
    }

    public function getActualTerm()
    {
        return min($this->input['term_requested'], 60);
    }

    public function getNAF()
    {
        return $this->input['amount_required'] + $this->total_actual_fees + $this->getActualBrokerFee();
    }

    public function getActualResidualAmount()
    {
        // dd($this->input['balloon_requested'], $this->getMaxAllowableResidual());
        $residual = min($this->input['balloon_requested'], $this->getMaxAllowableResidual());

        if (empty($residual)) {
            return 0;
        } else {
            return $residual;
        }
    }

    public function getProductTable()
    {
        // * Streamline
        $arr['Streamline']['Loan Amount'] = $this->input['amount_required'] > 50000 ? 0 : 1;
        $arr['Streamline']['ABN Reg'] = $this->input['abn_registered_term'] < 1 || empty($this->input['abn_registered_term']) ? 0 : 1;
        $arr['Streamline']['GST Reg'] = 1;
        $arr['Streamline']['Residence'] = 1;
        $arr['Streamline']['Financials'] = 1;
        $arr['Streamline']['Total'] = (array_sum($arr['Streamline']) == 5) ? 5 : 0;

        // * Primary
        $arr['Primary']['Loan Amount'] = $this->input['amount_required'] > 100000 ? 0 : 1;
        $arr['Primary']['ABN Reg'] = 1;
        $arr['Primary']['GST Reg'] = 1;
        $arr['Primary']['Residence'] = 1;
        $arr['Primary']['Financials'] = (in_array($this->input['business_income_verification_method'], ['Lite Documentation', 'Full Documentation'])) ? 1 : 0;
        $arr['Primary']['Total'] = (array_sum($arr['Primary']) == 5) ? 5 : 0;

        // * Premium
        $arr['Premium']['Loan Amount'] = $this->input['amount_required'] > 100000 && $this->input['amount_required'] < 140000 ? 1 : 0;
        $arr['Premium']['ABN Reg'] = 1;
        $arr['Premium']['GST Reg'] = $this->input['gst_registered_term'] > 0 ? 1 : 0;
        $arr['Premium']['Residence'] = (in_array($this->input['residential_status'], ['Mortgage', 'Own Outright']) || $this->input['property_owner'] == 'Yes') ? 1 : 0;
        $arr['Premium']['Financials'] = (in_array($this->input['business_income_verification_method'], ['Lite Documentation', 'Full Documentation'])) ? 1 : 0;
        $arr['Premium']['Total'] = (array_sum($arr['Premium']) == 5) ? 5 : 0;

        // * Premium Plus
        $arr['Premium Plus']['Loan Amount'] = $this->input['amount_required'] > 140000 ? 0 : 1;
        $arr['Premium Plus']['ABN Reg'] = $this->input['abn_registered_term'] < 1 || empty($this->input['abn_registered_term']) ? 0 : 1;
        $arr['Premium Plus']['GST Reg'] = $this->input['gst_registered_term'] > 0 ? 1 : 0;
        $arr['Premium Plus']['Residence'] = (in_array($this->input['residential_status'], ['Mortgage', 'Own Outright']) || $this->input['property_owner'] == 'Yes') ? 1 : 0;
        $arr['Premium Plus']['Financials'] = (in_array($this->input['business_income_verification_method'], ['Lite Documentation', 'Full Documentation'])) ? 1 : 0;
        $arr['Premium Plus']['Total'] = (array_sum($arr['Premium']) == 5) ? 5 : 0;

        // dd($arr);
        $keys = [];
        $count = 1;

        foreach ($arr as $key => $value) {
            $keys[] = [$value['Total'], $key];
        }

        return max($keys);
    }

    public function getBaseRate()
    {
        $result = DB::connection('quotes')->table('morris_base_rates')->where('product', $this->product[1])->first();

        if ($result) {
            return $result->rate;
        }
    }

    public function getMaxEarnNetOfGst($index)
    {
        // echo $this->input['amount_required'] .' * ' .$this->getBrokerageLoadingRates()[$index]; echo "<br>";
        return $this->input['amount_required'] * $this->getBrokerageLoadingRates()[$index] / 100;
    }

    public function getEarnRates($base_rate)
    {
        $broker_loading_rates = $this->getBrokerageLoadingRates();
        $earn_rates = [];

        foreach ($broker_loading_rates as $index => $value) {
            $earn_rates[] = $this->getMaxRateToCustomer($index, $base_rate);
        }

        return $earn_rates;
    }

    public function getRequestedRateWithoutEarnRules($earn_rates, $base_rate)
    {
        $requested_rate = $this->input['requested_writing_rate'];

        $n = count($earn_rates);

        for ($i = $n - 1; $i >= 0; $i--) {
            if ($requested_rate > $earn_rates[$i]) {
                $this->earn_rate_index = $i;

                return round($earn_rates[$i], 2);
            }
        }
        $this->earn_rate_index = 0;

        return $base_rate;
    }

    public function getWritingRate($earn_rates, $base_rate)
    {
        $requestedRate = $this->getRequestedRateWithoutEarnRules($earn_rates, $base_rate);

        return min($requestedRate, round($earn_rates[16], 2));
    }

    public function getMaxRateBasedNAF($index, $base_rate)
    {
        return $this->getMaxRateToCustomer($index, $base_rate);
    }

    public function getActualBrokerageEXGST($earn_rates, $writing_rate)
    {
        $earn_rates = array_map(function ($rate) {
            return round($rate, 2);
        }, $earn_rates);
        $key = array_keys($earn_rates, $writing_rate);
        $earn_rate_key = $key[0];

        return $this->getMaxEarnNetOfGst($earn_rate_key);
    }

    public function getMonthlyPayment($rate, $type)
    {
        $nper = $this->actual_term;
        $pv = $this->naf;
        $fv = $this->residual_amount;

        if ($type == 'actual') {
            $pv = $this->input['amount_required'];
        }

        $monthly_payment = CommonHelper::pmt($rate / 12, $nper, $pv, $fv, $this->payment_terms) + $this->constant['monthly_account_fee'];

        return number_format((float) $monthly_payment, 2, '.', '');
    }

    public function getCommissionIncGST($output, $actual_brokerage_ex_gst = null)
    {
        if ($output == 'actual') {
            if (InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
                return $actual_brokerage_ex_gst;
            }

            return $this->getAsPercentageA()['brokerage_gst'] * 1.1;
        }

        if ($output == 'base') {
            return $this->getMaxEarnNetOfGst(0) * 1.1;
        }

        if ($output == 'max') {
            return $this->getMaxEarnNetOfGst(16) * 1.1;
        }
    }

    public function getActualCustomerRate($writing_rate)
    {
        return (InputHelper::checkInputValue($this->input, 'requested_writing_rate'))
            ? $writing_rate : $this->getAsPercentageB()['customer_rate'];
    }

    private function getLenderFee()
    {
        switch ($this->product[1]) {
            case 'Streamline':
                return 650;

            case 'Primary':
                return 695;

            default:
                return 1095;
        }
    }

    private function getResidualAmount()
    {
        $termColumn = $this->actual_term;

        if ($this->actual_term > 60) {
            $termColumn = '>60';
        }

        $productCanHaveBaloon = $this->vehicle_age < 6 ? 'Yes' : 'No';
        $applicableRow = ($this->product === 'Streamline' || $this->product === 'Primary') ? 'Streamline and Primary' : 'Prem and Prem Plus';

        if ($productCanHaveBaloon == 'Yes') {
            return $this->constant['residual_table'][$applicableRow][$termColumn];
        }
    }

    private function getMaxAllowableResidual()
    {
        // dd("here",$this->input['amount_required'], $this->getResidualAmount());
        return ($this->input['amount_required'] * $this->getResidualAmount()) / 100;
    }

    private function getBrokerageLoadingRates()
    {
        $a = 0;
        $y = 0;

        while ($y <= 20) {
            if ($y == 0) {
                $a = 0.00;
            } else {
                $a = $a + 0.5;
            }

            $arr[] = $a;

            $y++;
        }

        return $arr;
    }

    private function getMaxEarnNaf($index)
    {
        // echo $this->getMaxEarnNetOfGst($index); echo "<br>";
        return $this->input['amount_required'] + $this->getMaxEarnNetOfGst($index);
    }

    private function getMaxEarnPayment($index, $base_rate)
    {
        $rate = $base_rate;
        $nper = (int) $this->actual_term;
        $pv = $this->getMaxEarnNaf($index);
        $fv = $this->residual_amount;
        $max_earn_payment = CommonHelper::pmt($rate / 12, $nper, $pv, $fv, CommonHelper::getPaymentTermsType($this->input['payment_terms']));

        return $max_earn_payment;
    }

    private function getMaxRateToCustomer($index, $base_rate)
    {
        $nper = $this->actual_term;
        $pmt = $this->getMaxEarnPayment($index, $base_rate);
        // echo $pmt; echo "<br>";
        $pv = $this->input['amount_required'];
        $fv = $this->residual_amount;

        // echo 'residual ---> ' .$fv; echo "<br>";
        return CommonHelper::rate($nper, $pmt, $pv, $fv, CommonHelper::getPaymentTermsType($this->input['payment_terms'])) * 12;
    }

    private function getAsPercentageA()
    {
        $variables = [];
        $nafBeforeFees = $this->input['amount_required'];

        $variables['max_brokerage'] = .08;

        $variables['requested'] = (InputHelper::checkInputValue($this->input, 'brokerage_amount')) ? $this->input['brokerage_amount'] / $nafBeforeFees : 0;

        $variables['actual'] = min($variables['max_brokerage'], $variables['requested']);

        $variables['rate_addon'] = 0;

        $variables['brokerage_gst'] = ($variables['actual'] * $nafBeforeFees);

        return $variables;
    }

    private function getAsPercentageB()
    {
        $variables = [];
        $baseRate = $this->getBaseRate();
        $percentage = $this->getAsPercentageA();
        $nafBeforeFees = $this->input['amount_required'];
        $actualTerm = $this->getActualTerm();
        $residualAmount = $this->getActualResidualAmount();
        $paymentTerms = $this->getPaymentTerms();

        $variables['lender_rate'] = $baseRate;

        $variables['naf_inc_brokerage'] = $percentage['brokerage_gst'] + $nafBeforeFees;

        $variables['payment'] = CommonHelper::pmt($variables['lender_rate'] / 12, $actualTerm, $variables['naf_inc_brokerage'], $residualAmount, $paymentTerms);

        $variables['customer_rate'] = CommonHelper::rate($actualTerm, $variables['payment'], $nafBeforeFees, $residualAmount, $paymentTerms) * 12;

        return $variables;
    }
}
