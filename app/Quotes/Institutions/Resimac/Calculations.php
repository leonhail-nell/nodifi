<?php

namespace App\Quotes\Institutions\Resimac;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class Calculations
{
    const RESIDUAL_TABLE = [
        '12' => 50, '24' => 50, '36' => 50, '48' => 40, '60' => 30, '>60' => 0,
    ];

    protected $input;

    protected $constant;

    protected $requested_age_eot;

    protected $actual_term;

    protected $total_actual_fees;

    protected $actual_age_eot;

    protected $naf;

    protected $residual_amount;

    protected $payment_terms;

    protected $vehicle_age;

    protected $term_years;

    public function __construct($input, $constant)
    {
        $this->input = $input;
        $this->constant = $constant;
        $this->requested_age_eot = $this->getRequestedAgeEOT();
        $this->payment_terms = $this->getPaymentTerms();
        $this->vehicle_age = InputHelper::getVehicleAge($this->input);
        $this->term_years = InputHelper::getTermYears($this->input);
        $this->actual_term = $this->getActualTerm();
        $this->actual_age_eot = $this->getActualAgeEOT();
        $this->total_actual_fees = $this->getTotalActualFees();
        $this->naf = $this->getNAF();
        $this->residual_amount = $this->getActualResidualAmount();
    }

    public function isSelfDec()
    {
        if ($this->input['business_income_verification_method'] == 'Self Declaration') {
            return 'Yes';
        }

        return 'No';
    }

    public function getResidualAmount()
    {
        $row = $this->getApplicableRow();
        $termColumn = $this->actual_term;

        if ($this->productCanHaveBalloon()) {
            $percent = DB::connection('quotes')->table('resimac_residual_guidelines')
                ->where('row', $row)
                ->where('term', $termColumn)
                ->first();

            if ($percent) {
                return $percent->percentage;
            }
        }

        return 0;
    }

    public function getActualResidualAmount()
    {
        $residual = min($this->input['balloon_requested'], $this->getMaxAllowableResidual());

        if (empty($residual)) {
            return 0;
        } else {
            return $residual;
        }
    }

    public function getPaymentTerms()
    {
        return ($this->input['payment_terms'] == 'In Arrears') ? 0 : 1;
    }

    public function getTotalActualFees()
    {
        if ($this->input['vendor_type'] == 'Dealer') {
            return $this->constant['consumer_fee'] + $this->constant['ppsr'];
        }

        return $this->constant['consumer_fee'] + $this->constant['ppsr'] + $this->constant['private_sale_lease'];
    }

    public function getRequestedAgeEOT()
    {
        return InputHelper::getRequestedAgeAtEOT($this->input);
    }

    public function getActualAgeEOT()
    {
        return ($this->actual_term / 12) + $this->vehicle_age;
    }

    public function getActualTerm()
    {
        if ($this->requested_age_eot <= $this->getMaxAgeAtEOTAsset1()) {
            $val = $this->input['term_requested'];
        } else {
            $val = ($this->term_years - ($this->requested_age_eot - $this->getMaxAgeAtEOTAsset1())) * 12;
        }

        return min(max(0, $val), 60);
    }

    public function getMaximumBrokerFee()
    {
        return ($this->input['vendor_type'] == 'Dealer') ? 990 : 880;
    }

    public function getActualBrokerFee()
    {
        return min($this->getMaximumBrokerFee(), $this->input['requested_broker_fee']);
    }

    public function getNAF()
    {
        return $this->input['amount_required'] + $this->total_actual_fees + $this->getActualBrokerFee();
    }

    public function getLTVOffRetail()
    {
        if ($this->input['retail_value']) {
            return $this->naf / $this->input['retail_value'];
        }

        return 0;
    }

    public function getLTVApplicable()
    {
        return $this->getLTVOffRetail();
    }

    public function getActuaCreditScore()
    {
        if ($this->isSelfDec() == 'Yes') {
            return ($this->input['employment_type'] == 'Self Employed - Sole Trader') ? 650 : 600;
        }

        return ($this->input['employment_type'] == 'Self Employed - Sole Trader') ? 600 : 550;
    }

    public function getActualMaxLoanSize()
    {
        if ($this->isSelfDec() == 'Yes') {
            return $this->selfDecPolicy();
        } elseif ($this->input['business_income_verification_method'] == 'Lite Documentation') {
            return $this->liteDocPolicy();
        }

        return $this->fullDocPolicy();
    }

    public function selfDecPolicy()
    {
        // No Doc (Self Dec)
        $rateChartSelection = array_sum($this->getRateChartSelection());
        $clientProfile = $this->getClientProfile();

        if (in_array($clientProfile, ['Premium Plus', 'Premium'])) {
            if ($rateChartSelection == 4) {
                return 250000;
            } elseif ($rateChartSelection == 3) {
                return 0;
            } else {
                return 300000;
            }
        }

        if ($clientProfile == 'Standard') {
            if ($rateChartSelection == 3) {
                return 0;
            } else {
                return 200000;
            }
        }

        if ($clientProfile == 'Basic') {
            return 100000;
        }
    }

    public function fullDocPolicy()
    {
        $rateChartSelection = array_sum($this->getRateChartSelection());
        $clientProfile = $this->getClientProfile();

        if (in_array($clientProfile, ['Premium Plus', 'Premium'])) {
            if ($rateChartSelection == 4) {
                return 250000;
            } else {
                return 400000;
            }
        }

        if ($clientProfile == 'Standard') {
            if ($rateChartSelection == 4) {
                return 250000;
            } else {
                return 300000;
            }
        }

        if ($clientProfile == 'Basic') {
            return 150000;
        }
    }

    public function liteDocPolicy()
    {
        $rateChartSelection = array_sum($this->getRateChartSelection());
        $clientProfile = $this->getClientProfile();

        if (in_array($clientProfile, ['Premium Plus', 'Premium'])) {
            if ($rateChartSelection == 4) {
                return 250000;
            } else {
                return 450000;
            }
        }

        if ($clientProfile == 'Standard') {
            if ($rateChartSelection == 4) {
                return 250000;
            } else {
                return 400000;
            }
        }

        if ($clientProfile == 'Basic') {
            return 200000;
        }
    }

    public function getNonAsset20Deposit()
    {
        $this->input['trade_in_amount'] = $this->input['trade_in_amount'] ?? 0;

        $trade_in_amount = $this->input['deposit'] + $this->input['trade_in_amount'];
        $vehicle_amount = ($this->input['vehicle_purchase_price'] + $this->input['payout_amount']) * 0.2;

        return (float) $trade_in_amount >= (float) $vehicle_amount;
    }

    public function getNonAsset10Deposit()
    {
        $this->input['trade_in_amount'] = $this->input['trade_in_amount'] ?? 0;

        $trade_in_amount = $this->input['deposit'] + $this->input['trade_in_amount'];
        $vehicle_amount = ($this->input['vehicle_purchase_price'] + $this->input['payout_amount']) * 0.1;

        return (float) $trade_in_amount >= (float) $vehicle_amount;
    }

    public function getMaxEarnPaymentTable()
    {
        $naf = $this->getMaxEarnNAF();
        $rate = $this->getBaseRate();
        $arr = [];

        foreach ($naf as $key => $value) {
            $nper = $this->actual_term;
            $pv = $value;
            $fv = $this->residual_amount;
            $lenderRate = $rate;

            if ($key >= 11) {
                $lenderRate = $rate + $this->getLenderRate($key);
            }

            $earn = CommonHelper::pmt($lenderRate / 12, $nper, $pv, $fv, 1);
            // $arr[] = number_format((float)$earn, 2, '.', '');
            $arr[] = (float) $earn;
        }

        return $arr;
    }

    public function getLenderRate($key)
    {
        switch ($key) {
            case 11:
            case 12:
                return 0.5;

            case 13:
            case 14:
                return 1.0;

            case 15:
            case 16:
                return 1.5;

            case 17:
            case 18:
                return 2.0;

            case 19:
            case 20:
                return 2.5;

            default:
                return 0;
        }
    }

    // brokerage loading
    public function getMaxRateCustomerTable()
    {
        $arr = [];
        $earn = $this->getMaxEarnPaymentTable();

        foreach ($earn as $key => $value) {
            $nper = $this->actual_term;
            $pmt = $value;
            $pv = $this->naf;
            $fv = $this->residual_amount;

            $rate = CommonHelper::rate($nper, $pmt, $pv, $fv, 1) * 12;
            // $arr[] = number_format((float)$rate, 2, '.', '');
            $arr[] = (float) $rate;
        }

        return $arr;
    }

    public function getMaxEarnRateAllowed()
    {
        $max_brokerage = $this->maxBrokerage();
        $earn_rates_lookup = $this->getEarnRateTable();

        return $earn_rates_lookup[$max_brokerage];
    }

    public function getRequestedRate()
    {
        return $this->input['requested_writing_rate'];
    }

    public function getRequestedRateWithoutEarnRules()
    {
        $earnRateTable = $this->getEarnRateTable();
        $requestedRate = $this->getRequestedRate();
        $rate = $earnRateTable['0.00'];

        rsort($earnRateTable);

        foreach ($earnRateTable as $earnRate) {
            if ($requestedRate >= $earnRate) {
                $rate = $earnRate;

                break;
            }
        }

        return $rate;
    }

    public function getActualWritingRate()
    {
        return min($this->getRequestedRateWithoutEarnRules(), $this->getMaxEarnRateAllowed());
    }

    public function getCustomerRates($monthlyRate, $type)
    {
        if ($type == 'actual') {
            if (InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
                return $this->getActualWritingRate();
            }

            return $this->getAsPercentageB()['customer_rate'];
        }

        $pv = -($monthlyRate - $this->constant['monthly_account_fee']);

        return CommonHelper::rate($this->actual_term, -$pv, $this->getNAF(), $this->residual_amount, 1) * 12;
    }

    public function getMaxEarnRow()
    {
        return $this->getMaxEarnRateAllowed();
    }

    public function getActualBrokerageEXGST()
    {
        $brokerage_row = $this->getBrokerageRow();
        $earn = $this->getMaxEarnEXCGST();

        $rates = $this->getEarnRateTable();

        foreach ($rates as $key => $value) {
            if ($value == $brokerage_row) {
                if ($earn) {
                    return $earn[$key];
                }
            }
        }
    }

    public function getMaximumBrokerageEXGST()
    {
        $brokerage_row = $this->getMaxEarnRow();
        $earn = $this->getMaxEarnEXCGST();

        $rates = $this->getEarnRateTable();

        foreach ($rates as $key => $value) {
            if ($value == $brokerage_row) {
                if ($earn) {
                    return $earn[$key];
                }
            }
        }
    }

    public function getMonthlyPayment($rate)
    {
        $nper = $this->actual_term;
        $pv = $this->naf;
        $fv = $this->residual_amount;

        $monthly_payment = CommonHelper::pmt($rate / 12, $nper, $pv, $fv, $this->payment_terms) + $this->constant['monthly_account_fee'];

        return number_format((float) $monthly_payment, 2, '.', '');
    }

    public function getCommissionIncGST($rate)
    {
        switch ($rate) {
            case 'actual':
                if (InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
                    return $this->getActualBrokerageEXGST() * 1.1;
                }

                return $this->getAsPercentageA()['brokerage_gst'] * 1.1;

            case 'base':
                return $this->getMaxEarnEXCGST()['0.00'];

            case 'max':
                return $this->getMaximumBrokerageEXGST() * 1.1;

            default:
                // code...
                break;
        }
    }

    public function getTotalActualFee()
    {
        return $this->total_actual_fees;
    }

    public function getBaseRate()
    {
        return $this->getApplicableRate() + $this->getRateLoadings();
    }

    public function getRateChartSelection()
    {
        $rateChart = [
            'Primary' => 0,
            'Secondary' => 0,
            'Tertiary' => 0,
            'Motor Vehicles' => 0,
        ];

        $assetType = data_get($this->input, 'asset_type');
        $subAssetType = data_get($this->input, 'sub_asset_type');

        if (in_array($subAssetType, ['Material Handling - Fork Lifts, Scissor Lifts, etc', 'Caravan', 'Camper Trailer'])
            || in_array($assetType, ['Heavy Vehicles', 'Agricultural Machinery', 'Yellow Goods'])
        ) {
            $rateChart['Primary'] = 1;
        } elseif (in_array($subAssetType, ['Industrial Plant - Lathes, Presses, etc', 'Medical Equipment'])) {
            $rateChart['Secondary'] = 2;
        } elseif (in_array($subAssetType, ['Office Equipment - Copiers, Printers, etc', 'Computer Hardware'])) {
            $rateChart['Tertiary'] = 3;
        } elseif ($assetType == 'Motor Vehicle' || $subAssetType == 'Motorbike - Road Registered') {
            $rateChart['Motor Vehicles'] = 4;
        }

        return $rateChart;
    }

    public function getActualBaseRate()
    {
        if (InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
            $rateKey = array_search($this->getActualWritingRate(), $this->getMaxRateCustomerTable());

            return $this->getLenderRate($rateKey) + $this->getBaseRate();
        }

        return $this->getAsPercentageBLenderRate();
    }

    public function getMaxBaseCustomerRate()
    {
        $rateKey = array_search($this->getMaxEarnRateAllowed(), $this->getMaxRateCustomerTable());

        return $this->getLenderRate($rateKey) + $this->getBaseRate();
    }

    public function getActualMonthlyPayment()
    {
        if (InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
            return CommonHelper::pmt($this->getRate() / 12, $this->getActualTerm(), $this->getNAF(), $this->residual_amount, 1);
        }

        return $this->getAsPercentageB()['payment'];
    }

    public function getActualMonthlyPaymentCalc()
    {
        $naf = $this->getNAF() + $this->getCommissionIncGST('actual');
        $term = $this->actual_term;

        $rateKey = array_search($this->getActualWritingRate(), $this->getMaxRateCustomerTable());
        $apr = $this->getActualBaseRate() / 100;

        $aprZ = 1.5;
        $aprAA = 3.75;

        $i = $apr / 12;
        $v = 1 / (1 + $i);

        $an = (1 - pow($v, $term)) / $i;

        $M1 = $naf / $an;

        $M2 = 1 / $an;

        $M3 = round(1 / $term * (1 + $apr / 365 * $aprZ) + ($M2 - 1 / $term) * (1 + $apr / 365 * $aprAA), 9);

        $residual_amount = $this->getActualResidualAmount();

        $arrears = (($naf - $residual_amount) * $M3) + ($residual_amount * $i);

        $advance = $arrears / (1 + $i);

        // Arrears
        $arrears1 = round($arrears, 2);
        $arrears2 = round($arrears, 2) + 4.95;

        // Advance
        $advance1 = round($advance, 2);
        $advance2 = round($advance, 2) + 4.95;

        return $advance2;
    }

    public function getMaxRateMonthlyPaymentCalc()
    {
        return ($this->input['amount_required'] < 50000) ? Arr::last($this->getMaxEarnPaymentTable()) : $this->getMaxEarnPaymentTable()[16];
    }

    public function isPropertyOwner()
    {
        return (in_array($this->input['residential_status'], ['Mortgage', 'Own Outright']) || $this->input['property_owner'] == 'Yes')
                ? 'Yes' : 'No';
    }

    // RATE formula in excel
    public function pmt($rate, $nper, $pv, $fv = 0, $type = 0)
    {
        // don't allow divide by zero
        if ($nper == 0) {
            return 0;
        }

        if ($rate > 0) {
            $pmt = (-$fv - $pv * pow(1 + $rate, $nper)) /
            (1 + $rate * $type) /
            ((pow(1 + $rate, $nper) - 1) / $rate);

            return $pmt;
        }

        return 0;
    }

    public function getBrokerageByPercent()
    {
        $percentageA = $this->getAsPercentageA();
        $naf = $this->getNAF();

        $nafCapitalised = $naf + ($percentageA['brokerage_gst'] * 1.1);
        $term = $this->actual_term;

        $rateKey = array_search($this->getActualWritingRate(), $this->getMaxRateCustomerTable());
        $apr = $this->getAsPercentageBLenderRate() / 100;
        $aprAn = 1.5;
        $aprAo = 3.75;

        $i = $apr / 12;
        $v = 1 / (1 + $i);

        $an = (1 - pow($v, $term)) / $i;

        $M1 = $nafCapitalised / $an;

        $M2 = 1 / $an;

        $M3 = round(1 / $term * (1 + $apr / 365 * $aprAn) + ($M2 - 1 / $term) * (1 + $apr / 365 * $aprAo), 9);

        $residual_amount = 0;

        $arrears = (($nafCapitalised - $residual_amount) * $M3) + ($residual_amount * $i);

        $advance = $arrears / (1 + $i);

        // Arrears
        $arrears1 = round($arrears, 2);
        $arrears2 = round($arrears, 2) + 4.95;

        // Advance
        $advance1 = round($advance, 2);
        $advance2 = round($advance, 2) + 4.95;

        return $advance2;
    }

    public function getClientProfile()
    {
        if ($this->isPropertyOwner() == 'Yes' && $this->input['abn_registered_term'] >= 6 && $this->input['gst_registered_term'] >= 3) {
            return 'Premium Plus';
        } elseif ($this->isPropertyOwner() == 'Yes' && $this->input['abn_registered_term'] >= 4 && $this->input['gst_registered_term'] >= 2) {
            return 'Premium';
        } elseif ($this->input['abn_registered_term'] >= 2 && $this->input['gst_registered_term'] >= 1 && ! in_array($this->input['residential_status'], ['Employer Provided', 'Boarder', 'Living With Parents'])) {
            return 'Standard';
        } elseif ($this->input['abn_registered_term'] >= 1 && $this->input['gst_registered_term'] >= 1 && ! in_array($this->input['residential_status'], ['Employer Provided', 'Boarder', 'Living With Parents'])) {
            return 'Basic';
        } else {
            return 'N/A';
        }
    }

    private function productCanHaveBalloon()
    {
        if ($this->input['asset_type'] === 'Motor Vehicle' && $this->vehicle_age <= 20) {
            return true;
        }

        if ($this->input['sub_asset_type'] === 'Motorbike - Road Registered' && $this->vehicle_age <= 3) {
            return true;
        }

        if ($this->input['asset_type'] == 'Yellow Goods' && $this->vehicle_age <= 7) {
            return true;
        }

        if (in_array($this->input['sub_asset_type'], ['Bus', 'Prime Mover', 'Rigid Truck (> 4.5t)', 'Trailer (truck)', 'Boat - Trailered', 'Jetski', 'Caravan', 'Camper Trailer']) && $this->vehicle_age <= 7) {
            return true;
        }

        return false;
    }

    private function getApplicableRow()
    {
        $rateChartSelection = array_sum($this->getRateChartSelection());

        return ($rateChartSelection == 4 && $this->vehicle_age <= 3) ? 1 : 2;
    }

    private function getMaxAllowableResidual()
    {
        $rateChartSelection = array_sum($this->getRateChartSelection());

        if ($this->getActualTerm() == 0 || $rateChartSelection == 2 || $rateChartSelection == 3) {
            return 0;
        }

        return ($this->input['amount_required'] * $this->getResidualAmount()) / 100;
    }

    private function getEarnEXGST()
    {
        $earn = 0;

        $x = 0;

        while ($x <= 19) {
            if ($x == 0) {
                $arr[] = sprintf('%.2f', $earn + 0);
            }
            $rate = $earn += 0.5;
            $arr[] = sprintf('%.2f', $rate);

            $x++;
        }

        return $arr;
    }

    private function getMaxEarnEXCGST()
    {
        $arr = [];
        $earn = $this->getEarnEXGST();

        foreach ($earn as $key => $value) {
            $arr[$value] = ($this->input['amount_required'] * $value) / 100;
        }

        return $arr;
    }

    private function getMaxEarnNAF()
    {
        $arr = [];
        $earn = $this->getMaxEarnEXCGST();

        foreach ($earn as $key => $value) {
            $arr[] = $this->naf + ($value * 1.1);
        }

        return $arr;
    }

    private function getEarnRateTable()
    {
        $earn = $this->getMaxRateCustomerTable();
        $rates = $this->getEarnEXGST();

        $x = 0;
        $arr = [];

        foreach ($earn as $key => $value) {
            $k = sprintf('%.2f', $rates[$x]);
            $arr[$k] = $value;

            $x++;
        }

        return $arr;
    }

    private function getBrokerageRow()
    {
        return $this->getActualWritingRate();
    }

    private function getRateLoadings()
    {
        $rate_loadings = [];
        $rateChartSelection = $this->getRateChartSelection();
        $clientProfile = $this->getClientProfile();

        $rate_loadings['Private Sale'] = 0;

        if ($this->input['vendor_type'] == 'Private Sale') {
            $rate_loadings['Private Sale'] = 1;
        }

        $rate_loadings['Premium Plus'] = 0;

        if ($clientProfile == 'Premium Plus') {
            $rate_loadings['Premium Plus'] = -0.5;
        }

        $rate_loadings['Sole Trader or Partnership'] = 0;

        $rate_loadings['Chart 2 Only Asset Age > 15yrs EOT'] = 0;

        if ($this->actual_age_eot > 15) {
            $rate_loadings['Chart 2 Only Asset Age > 15yrs EOT'] = 2;
        }

        $rate_loadings['EV Discount'] = 0;

        if ($this->input['electric_vehicle'] == 'Full Electric') {
            $rate_loadings['EV Discount'] = -0.9;
        }

        $rate_loadings['Prime Mover'] = 0;

        if ($this->input['sub_asset_type'] == 'Prime Mover') {
            $rate_loadings['Prime Mover'] = 2;
        }

        $rate_loadings['Classic Cars'] = 0;

        if ($this->vehicle_age >= 30) {
            $rate_loadings['Classic Cars'] = 2;
        }

        $rate_loadings['Tertiary'] = 0;

        if ($rateChartSelection['Tertiary'] == 2) {
            $rate_loadings['Tertiary'] = 2;
        }

        $rate_loadings['Loan Term <24 months'] = 0;

        if ($this->actual_term < 25) {
            $rate_loadings['Loan Term <24 months'] = 0.5;
        }

        $rate_loadings['Asset over 3 years old at Start'] = 0;

        if ($this->vehicle_age > 3 && $this->input['asset_type'] !== 'Motor Vehicle') {
            $rate_loadings['Asset over 3 years old at Start'] = 0.5;
        }

        $rate_loadings_sum = array_sum($rate_loadings);

        return min($this->constant['max_rate_loading'], $rate_loadings_sum);
    }

    private function getLoanSizeRow()
    {
        /*if ($this->naf > 100000) {
            return '$100k - $250k';
        }elseif ($this->naf > 50000) {
            return '$50k - $100k';
        }else{
            return '$5k - $50k';
        }*/

        return '$5 - $250k';
    }

    private function getApplicableRate()
    {
        $applicable_rate = 0;
        $loan_size = $this->getLoanSizeRow();
        $chart = array_sum($this->getRateChartSelection());

        if ($chart == 4 && $this->vehicle_age > 3) {
            $category = 'Motor Vehicle Over 3 Years';
        } elseif ($chart == 4) {
            $category = 'Motor Vehicle';
        } elseif ($chart == 1) {
            $category = 'Primary Assets';
        } elseif ($chart == 2) {
            $category = 'Secondary Assets';
        } else {
            $category = 'N/A';
        }

        $result = DB::connection('quotes')->table('resimac_base_rates')
            ->where('category', $category)
            ->where('loan_size', $loan_size)
            ->first();

        if ($result) {
            $applicable_rate = $result->rate;
        }

        return $applicable_rate;
    }

    private function maxBrokerage()
    {
        if ($this->naf > 50000) {
            return '8.00';
        }

        return '10.00';
    }

    private function getRate()
    {
        if (InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
            return $this->getActualWritingRate();
        }

        return $this->getAsPercentageB()['customer_rate'];
    }

    private function getMaxAgeAtEOTAsset1()
    {
        switch (array_sum($this->getRateChartSelection())) {
            case 4:
                return 25;

            case 3:
                return 5;

            case 2:
                return 10;

            default:
                return 25;
        }
    }

    private function getAsPercentageA()
    {
        $variables = [];
        $nafBeforeFees = $this->input['amount_required'];

        $variables['max_brokerage'] = ($nafBeforeFees < 50000) ? .10 : .08;

        $variables['requested'] = (InputHelper::checkInputValue($this->input, 'brokerage_amount')) ? $this->input['brokerage_amount'] / $nafBeforeFees : 0;

        $variables['actual'] = min($variables['max_brokerage'], $variables['requested']);

        $variables['rate_addon'] = $this->getRateAddOn($variables['actual'] * 100);

        $variables['brokerage_gst'] = ($variables['actual'] * $nafBeforeFees);

        return $variables;
    }

    private function getRateAddOn($actual)
    {
        if ($actual > 9) {
            return 2.5;
        } elseif ($actual > 8) {
            return 2;
        } elseif ($actual > 7) {
            return 1.5;
        } elseif ($actual > 6) {
            return 1;
        } elseif ($actual > 5) {
            return 0.5;
        }

        return 0;
    }

    private function getAsPercentageB()
    {
        $variables = [];
        $naf = $this->getNaf();

        $variables['payment'] = CommonHelper::negativePMT(($this->getAsPercentageBLenderRate() / 100) / 12, (int) ($this->actual_term), -(int) $naf - ($this->getAsPercentageA()['brokerage_gst'] * 1.1), $this->residual_amount, 1);

        $variables['customer_rate'] = CommonHelper::rate($this->actual_term, $variables['payment'], $naf, $this->residual_amount, 1) * 12;

        return $variables;
    }

    private function getAsPercentageBLenderRate()
    {
        return $this->getBaseRate() + $this->getAsPercentageA()['rate_addon'];
    }
}
