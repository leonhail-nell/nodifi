<?php

namespace App\Quotes\Institutions\FinanceOneCommercial;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;

class Calculations
{
    protected $inputs;

    protected $constants;

    protected $brokerageLoading;

    protected $naf;

    protected $riskFee;

    public function __construct($inputs, $constants)
    {
        $this->inputs = $inputs;
        $this->constants = $constants;

        $this->brokerageLoading = [
            '0.00' => [],
            '0.50' => [],
            '1.00' => [],
            '1.50' => [],
            '2.00' => [],
            '2.50' => [],
            '3.00' => [],
            '3.50' => [],
            '4.00' => [],
            '4.50' => [],
            '5.00' => [],
            '5.50' => [],
            '6.00' => [],
            '6.50' => [],
            '7.00' => [],
            '7.50' => [],
            '8.00' => [],
        ];
    }

    public function calculateVariables()
    {
        $this->riskFee = $this->getRiskFee();
    }

    public function getPaymentTerms()
    {
        return 0;
        // return ($this->inputs['payment_terms'] == "In Arrears") ? 0 : 1;
    }

    public function getNafBeforeFees()
    {
        return $this->inputs['amount_required'];
    }

    public function getRequestedRate()
    {
        return $this->inputs['requested_writing_rate'];
    }

    public function getNaf()
    {
        return $this->getNafBeforeFees() + $this->getTotalActualLenderFees();
    }

    public function getBrokerageLoading($columnName)
    {
        $this->getBrokerageLoadingTable();
        $writingRate = $this->getActualWritingRate();
        $key = array_search($writingRate, array_column($this->brokerageLoading, 'max_rate_to_customer'));
        $earnRates = array_keys($this->brokerageLoading);

        return $this->brokerageLoading[$earnRates[$key]][$columnName];
    }

    public function getBrokerageLoadingTable()
    {
        $baseRate = $this->getBaseRate();
        $nafBeforeFees = $this->getNafBeforeFees();
        $termYears = $this->inputs['term_requested'] / 12;
        $naf = $this->getNaf();
        $earnRateList = [];

        foreach ($this->brokerageLoading as $key => $value) {
            $earnRate = $key;

            $this->brokerageLoading[$key]['max_earn_inc_gst'] = ($nafBeforeFees * ($earnRate / 100)) * 1.1;

            $this->brokerageLoading[$key]['max_earn_naf'] = $naf + $this->brokerageLoading[$key]['max_earn_inc_gst'];

            $this->brokerageLoading[$key]['lender_rate'] = ($this->getLenderRateTable($key) + $baseRate);
            $this->brokerageLoading[$key]['max_earn_payment'] = CommonHelper::pmt($this->brokerageLoading[$key]['lender_rate'] / 12, $this->getActualTerm(), $this->brokerageLoading[$key]['max_earn_naf'], $this->getActualResidualAmount(), 0);
            $this->brokerageLoading[$key]['max_rate_to_customer'] = round(CommonHelper::rate($this->getActualTerm(), $this->brokerageLoading[$key]['max_earn_payment'], $naf, $this->getActualResidualAmount(), 0) * 12, 2);

            if ($earnRate != 0) {
                $earnRateList[$key.'% Earn Rate'] = $this->brokerageLoading[$key]['max_rate_to_customer'];
            } else {
                $earnRateList['Base Rate'] = round($baseRate, 2);
            }
        }

        return $earnRateList;
    }

    public function getMaxTermBasedonTier()
    {
        if ($this->getTier() != 3) {
            if ($this->constants['vehicle_age'] <= 8) {
                return 84;
            } elseif ($this->constants['vehicle_age'] <= 9) {
                return 72;
            } elseif ($this->constants['vehicle_age'] >= 10) {
                return 60;
            }
        }

        return 60;
    }

    public function getMaxTermBasedOnAge()
    {
        if ($this->getTier() != 3) {
            return $this->getMaxTermBasedonTier();
        } else {
            return min(60 - (($this->getRequestedAgeEOT() - $this->constants['max_age_eot_if_silver']) * 12), $this->getMaxTermBasedonTier());
        }
    }

    public function getRequestedAgeEOT()
    {
        $termYears = $this->inputs['term_requested'] / 12;

        return $this->constants['vehicle_age'] + $termYears;
    }

    public function getActualAgeEOT()
    {
        $termYears = $this->getActualTerm() / 12;

        return Date::now()->subYears($this->inputs['vehicle_year'])->year + $termYears;
    }

    public function getActualTerm()
    {
        return $this->inputs['term_requested'];
    }

    public function getActualResidualAmount()
    {
        return min(0, $this->inputs['balloon_requested']);
    }

    public function getLenderRateTable($key)
    {
        $rates = [
            '4.50' => ($this->getTier() == 3) ? 1.00 : 0.50,
            '5.00' => ($this->getTier() == 3) ? 1.00 : 0.50,
            '5.50' => ($this->getTier() == 3) ? 2.00 : 1.00,
            '6.00' => ($this->getTier() == 3) ? 2.00 : 1.00,
            '6.50' => ($this->getTier() == 3) ? 3.00 : 1.50,
            '7.00' => ($this->getTier() == 3) ? 3.00 : 1.50,
            '7.50' => ($this->getTier() == 3) ? 4.00 : 2.00,
            '8.00' => ($this->getTier() == 3) ? 4.00 : 2.00,
        ];

        return (isset($rates[$key])) ? $rates[$key] : 0;
    }

    public function getRiskFee()
    {
        $nafBeforeFees = $this->getNafBeforeFees();

        if ($this->getTier() == 3) {
            if ($nafBeforeFees < 10000) {
                return 995;
            } elseif ($nafBeforeFees >= 10000 && $nafBeforeFees < 20000) {
                return 1495;
            } elseif ($nafBeforeFees >= 20000) {
                return 1995;
            }
        }

        return 0;
    }

    public function getActualWritingRate()
    {
        $baseRate = $this->getBaseRate();
        $earnRateList = $this->getBrokerageLoadingTable();
        $earnRates = array_reverse($earnRateList);
        $requestedRate = $this->getRequestedRate();

        foreach ($earnRates as $rate) {
            if ($requestedRate >= $rate) {
                return $rate;
            }
        }

        return $baseRate;
    }

    public function getTotalActualLenderFees()
    {
        return $this->riskFee + $this->getChattelMortgageLenderFee() + $this->getActualBrokerFee();
    }

    public function getBankFees()
    {
        return $this->getRiskFee() + $this->getChattelMortgageLenderFee();
    }

    public function getMaximumBrokerFee()
    {
        if ($this->isPlusProduct()) {
            return 1430;
        }

        if ($this->inputs['vehicle_purchase_price'] > 14000) {
            return 1100;
        } else {
            return min(990, (10 / 100) * $this->inputs['vehicle_purchase_price']);
        }
    }

    public function getActualBrokerFee()
    {
        return min($this->inputs['requested_broker_fee'], $this->getMaximumBrokerFee());
    }

    public function getBaseRate()
    {
        $rate = 0;

        switch ($this->getTier()) {
            case 1:
                $category = 'Platinum';

                break;

            case 2:
                $category = 'Gold';

                break;

            case 3:
                $category = 'Silver';

                break;

            case 4:
                $category = 'Plus';

                break;

            default:
                $category = null;

                break;
        }

        $result = DB::connection('quotes')->table('finance_one_base_rates')
            ->where('category', $category)
            ->first();

        if (! empty($result)) {
            $rate = $result->rate;
        }

        return $rate + $this->getRateLoadings();
    }

    public function getRateLoadings()
    {
        $rate = 0;

        if ($this->isPrimaryAsset() == 'Yes' && $this->getActualAgeEOT() >= 25) {
            $rate += 2;
        }

        if ($this->isPrimaryAsset() == 'No') {
            $rate += 2;
        }

        if (in_array($this->inputs['vendor_type'], ['Sale & Buy Back', 'Finance One - Commercial'])) {
            $rate += 2;
        }

        if ($this->isPlusProduct() && ! $this->isPropertyOwner() && $this->depositPercentage() < 10) {
            $rate += 1;
        }

        return $rate;
    }

    public function isPrimaryAsset()
    {
        $assetTypes = ['Motor Vehicle', 'Heavy Vehicles', 'Yellow Goods', 'Agricultural Machinery', 'Leisure Goods'];
        $subAssetTypes = ['Caravan', 'Camper Trailer', 'Motorhome', 'Material Handling - Fork Lifts, Scissor Lifts, etc'];

        if (in_array($this->inputs['asset_type'], $assetTypes) || in_array($this->inputs['sub_asset_type'], $subAssetTypes)) {
            return 'Yes';
        }

        return 'No';
    }

    public function isSelfDec()
    {
        return ($this->inputs['business_income_verification_method'] == 'Full Documentation') ? 'No' : 'Yes';
    }

    public function getTier()
    {
        if ($this->isPlusProduct()) {
            return 4;
        }

        $abn = $this->inputs['abn_registered_term'];
        $residentialStatus = $this->inputs['residential_status'];
        $residentialLength = $this->getResidentialLength();

        $tier['18 Months ABN'] = 0;

        if (($abn >= 1.5 && $residentialLength >= 12 && ! in_array($residentialStatus, ['Boarder', 'Living With Parents'])) || ($abn >= 1.5 && $residentialLength >= 12 && $this->inputs['property_owner'] == 'Yes')) {
            return 1;
        }

        $tier['12 Months ABN'] = 0;

        if ($tier['18 Months ABN'] == 0 && $abn >= 1) {
            if ($residentialLength >= 12 || ! in_array($residentialStatus, ['Boarder', 'Living With Parents'])
                || $this->inputs['property_owner'] == 'Yes'
                || $residentialLength >= 24
            ) {
                return 2;
            }
        }

        $tier['<12 Months ABN'] = 0;

        if ((($tier['18 Months ABN'] == 0) && ($tier['12 Months ABN'] == 0) && ($abn > 0) && ($residentialLength >= 0.5) && ($residentialStatus !== 'Boarder' || $residentialStatus !== 'Living With Parents')) || (($this->inputs['property_owner'] ?? '') == 'Yes' || ($residentialLength >= 12))) {
            return 3;
        }

        return 0;
    }

    public function getResidentialLength()
    {
        return $this->inputs['term_current_residential'] ?? 0 ?: 12;
    }

    public function maxLoanAmountRules()
    {
        // $75,000 if GST<6months, profile if they are
        $gstRule = ($this->inputs['abn_registered_term'] < 0.5) ? 75000 : 150000;

        // $75,000 if non property, profile if they are
        $nonProperty = ($this->isPropertyOwner()) ? 150000 : 75000;

        // Max loan based on profile
        $maxLoanBasedOnProfile = 0;

        if ($this->getTier() == 1 || $this->getTier() == 2) {
            $maxLoanBasedOnProfile = 150000;
        } elseif ($this->getTier() == 3) {
            $maxLoanBasedOnProfile = 50000;
        }

        $maxLoanAmount = ($maxLoanBasedOnProfile) ? min($gstRule, $nonProperty, $maxLoanBasedOnProfile) : min($gstRule, $nonProperty);

        return $maxLoanAmount;
    }

    public function depositPercentage()
    {
        if ($this->inputs['vehicle_purchase_price'] == 0) {
            return -100;
        } else {
            return (($this->inputs['deposit'] + $this->inputs['trade_in_amount'] - $this->inputs['payout_amount']) / $this->inputs['vehicle_purchase_price']) * 100;
        }
    }

    public function getLTVOffRetail()
    {
        $vehicleCondition = $this->inputs['vehicle_condition'];
        $retailValue = $this->inputs['retail_value'];
        $dealerRetail = $this->inputs['dealer_retail'];

        if ($vehicleCondition == 'New') {
            $retail = $dealerRetail;
        } else {
            $retail = $retailValue;
        }

        if ($retail > 1000) {
            return $this->getNaf() / $retail;
        }

        return 0;
    }

    public function getRates()
    {
        $this->getBrokerageLoadingTable();

        $earnRateKeys = array_keys($this->brokerageLoading);
        $lastKey = count($this->brokerageLoading) - 1;
        $requestedWritingRate = InputHelper::checkInputValue($this->inputs, 'requested_writing_rate');
        $percentageB = $this->getAsPercentageB();

        return [
            'actual' => [
                'base-rate' => ($requestedWritingRate) ? $this->getBrokerageLoading('lender_rate') : $percentageB['lender_rate'],
                'customer-rate' => ($requestedWritingRate) ? $this->getActualWritingRate() : $percentageB['customer_rate'],
            ],
            'base' => [
                'base-rate' => $this->getBaseRate(),
                'customer-rate' => $this->getBaseRate(),
            ],
            'max' => [
                'base-rate' => $this->brokerageLoading[$earnRateKeys[$lastKey]]['lender_rate'],
                'customer-rate' => $this->brokerageLoading[$earnRateKeys[$lastKey]]['max_rate_to_customer'],
            ],
        ];
    }

    public function getMonthlyPayment($type, $baseRate)
    {
        $pv = -$this->getNaf() - $this->getCommisionIncGST($type);

        return CommonHelper::pmt($baseRate / 12, $this->getActualTerm(), -$pv, $this->getActualResidualAmount(), 0) + $this->getMonthlyAccountFee();
    }

    public function getMonthlyAccountFee()
    {
        return $this->isPlusProduct() ? 12 : $this->constants['monthly_account_fee'];
    }

    public function getCommisionIncGST($type)
    {
        switch ($type) {
            case 'actual':
                return (InputHelper::checkInputValue($this->inputs, 'requested_writing_rate'))
                    ? $this->getBrokerageLoading('max_earn_inc_gst')
                    : ($this->getAsPercentageA()['brokerage_gst'] * 1.1);

            case 'base':
                return 0;

            case 'max':
                $earnRateKeys = array_keys($this->brokerageLoading);
                $lastKey = count($this->brokerageLoading) - 1;

                return $this->brokerageLoading[$earnRateKeys[$lastKey]]['max_earn_inc_gst'];

            default:
                return 0;
        }
    }

    public function getChattelMortgageLenderFee()
    {
        if ($this->isPlusProduct()) {
            return ($this->inputs['vendor_type'] == 'Private Sale') ? 995 : 795;
        }

        return ($this->inputs['vendor_type'] == 'Private Sale') ? 1295 : 1095;
    }

    public function isPropertyOwner()
    {
        return in_array($this->inputs['residential_status'], ['Own Outright', 'Mortgage']) || $this->inputs['property_owner'] == 'Yes';
    }

    public function getMaxLoanPlus()
    {
        return ($this->isPropertyOwner()) ? 250000 : 100000;
    }

    public function isPlusProduct()
    {
        $countFail = 0;

        if (! $this->isAssetPasses()) {
            $countFail++;
        }

        if (! $this->isAbnPasses()) {
            $countFail++;
        }

        if (! $this->isGSTPasses()) {
            $countFail++;
        }

        if (! $this->incomeVerification()) {
            $countFail++;
        }

        if (! $this->residenceType()) {
            $countFail++;
        }

        if (! $this->creditScore()) {
            $countFail++;
        }

        if (! $this->adverse()) {
            $countFail++;
        }

        return $countFail === 0;
    }

    public function incomeVerification()
    {
        if ($this->getNafBeforeFees() > 100000 || $this->inputs['vendor_type'] === 'Sale & Buy Back') {
            return ! ($this->isSelfDec() === 'Yes');
        }

        return true;
    }

    private function getAsPercentageA()
    {
        $variables = [];
        $nafBeforeFees = $this->getNafBeforeFees();

        $variables['max_brokerage'] = 8;

        $variables['requested'] = ((InputHelper::checkInputValue($this->inputs, 'brokerage_amount')) ? $this->inputs['brokerage_amount'] / $nafBeforeFees : 0) * 100;

        $variables['actual'] = min($variables['max_brokerage'], $variables['requested']);

        $variables['rate_addon'] = $this->getRateAddOn($variables['actual']);

        $variables['brokerage_gst'] = $variables['actual'] / 100 * $nafBeforeFees;

        return $variables;
    }

    private function getRateAddOn($actual)
    {
        if ($actual > 7) {
            return 2;
        } elseif ($actual > 6) {
            return 1.5;
        } elseif ($actual > 5) {
            return 1;
        } elseif ($actual > 4) {
            return 0.5;
        }

        return 0;
    }

    private function getAsPercentageB()
    {
        $variables = [];
        $percentage = $this->getAsPercentageA();
        $baseRate = $this->getBaseRate();
        $actualTerm = $this->getActualTerm();
        $naf = $this->getNaf();
        $residualAmount = $this->getActualResidualAmount();
        $paymentTerms = $this->getPaymentTerms();

        $variables['lender_rate'] = $baseRate + $percentage['rate_addon'];

        $variables['naf_inc_brokerage'] = ($percentage['brokerage_gst'] * 1.1) + $naf;

        $variables['payment'] = CommonHelper::pmt($variables['lender_rate'] / 12, $actualTerm, $variables['naf_inc_brokerage'], $residualAmount, $paymentTerms);

        $variables['customer_rate'] = CommonHelper::rate($actualTerm, $variables['payment'], $naf, $residualAmount, $paymentTerms) * 12;

        return $variables;
    }

    private function isAssetPasses()
    {
        return in_array($this->inputs['asset_type'], [
            'Motor Vehicle', 'Heavy Vehicles',
            'Yellow Goods', 'Agricultural Machinery',
            'Leisure Goods',
        ]) || $this->inputs['sub_asset_type'] === 'Material Handling - Fork Lifts, Scissor Lifts, etc';
    }

    private function isAbnPasses()
    {
        return $this->inputs['abn_registered_term'] >= 1;
    }

    private function isGSTPasses()
    {
        return $this->inputs['gst_registered_term'] >= 0.5;
    }

    private function residenceType()
    {
        if ($this->inputs['property_owner'] == 'Yes') {
            return true;
        }

        return ! in_array($this->inputs['residential_status'], [
            'Boarder', 'Living With Parents',
            'Employer Provided', 'Renter Private',
        ]);
    }

    private function creditScore()
    {
        if (! filled($this->inputs['credit_score_range'])) {
            return true;
        }

        if ($this->inputs['credit_score_range'] > 0 && $this->inputs['credit_score_range'] < 600) {
            return false;
        }

        return true;
    }

    private function adverse()
    {
        return $this->inputs['credit_history'] === 'No Infringements';
    }
}
