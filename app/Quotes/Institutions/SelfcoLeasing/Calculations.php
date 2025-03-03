<?php

namespace App\Quotes\Institutions\SelfcoLeasing;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use Illuminate\Support\Facades\DB;

class Calculations
{
    protected $inputs;

    protected $constants;

    protected $assetCategories;

    protected $brokerageLoading;

    public function __construct($inputs, $constants)
    {
        $this->inputs = $inputs;
        $this->constants = $constants;
        $this->assetCategories = [
            'Primary' => 0,
            'Secondary' => 0,
            'Tertiary' => 0,
        ];
        $this->brokerageLoading = [];
    }

    public function getTotalLenderFees()
    {
        $actualFee = ($this->inputs['vendor_type'] == 'Private Sale' || $this->inputs['vendor_type'] == 'Sale & Buy Back') ? $this->constants['private_sale_lease_back_chattel_mortgage'] : $this->constants['chattel_mortgage'];

        return $this->constants['ppsr'] + $actualFee;
    }

    public function getMaxAgeEotAsset()
    {
        if ($this->inputs['sub_asset_type'] == 'POS Systems' ||
            $this->inputs['sub_asset_type'] == 'Solar Equipment' ||
            $this->inputs['sub_asset_type'] == 'Other - Not Listed' ||
            $this->inputs['sub_asset_type'] == 'Office Equipment - Copiers, Printers, etc' ||
            $this->inputs['sub_asset_type'] == 'Computer Hardware') {
            return 5;
        } elseif ($this->inputs['sub_asset_type'] == 'Prime Mover' ||
                    $this->inputs['sub_asset_type'] == 'Rigid Truck (> 4.5t)' ||
                    $this->inputs['sub_asset_type'] == 'Bus' ||
                    $this->inputs['sub_asset_type'] == 'Crane' ||
                    $this->inputs['asset_type'] == 'Agricultural Machinery' ||
                    $this->inputs['asset_type'] == 'Yellow Goods') {
            return 25;
        } elseif ($this->inputs['sub_asset_type'] == 'Medical Equipment' || $this->inputs['asset_type'] == 'Motor Vehicle') {
            return 15;
        } elseif (in_array($this->inputs['sub_asset_type'], ['Material Handling - Fork Lifts, Scissor Lifts, etc', 'Industrial Pant - Lathes,Presses, etc'])) {
            return 20;
        } else {
            return ($this->inputs['sub_asset_type'] == 'Trailer (truck)') ? 30 : 0;
        }
    }

    public function getMaxAgeEotTier()
    {
        return $this->getMaxAgeEotAsset();
    }

    public function getMaxAgeEot()
    {
        return min($this->getMaxAgeEotAsset(), $this->getMaxAgeEotTier());
    }

    public function getCurrentAssetAge()
    {
        return $this->constants['vehicle_age'];
    }

    public function getRequestedAgeEOT()
    {
        $termYears = $this->inputs['term_requested'] / 12;

        return $this->constants['vehicle_age'] + $termYears;
    }

    public function getDepositPercentage()
    {
        if ($this->inputs['vehicle_purchase_price'] == 0) {
            return -1;
        } else {
            return ($this->inputs['deposit'] + $this->inputs['trade_in_amount'] - $this->inputs['payout_amount']) / $this->inputs['vehicle_purchase_price'];
        }
    }

    public function getMaxTerm()
    {
        $assetCategory = $this->getAssetCategories();
        $tierResult = $this->getTierResult();

        if ($assetCategory != 1) {
            return 60;
        } elseif ($tierResult == 'A - Homeowner' && $assetCategory != '3' && $this->constants['vehicle_age'] < 10) {
            return 72;
        } else {
            return 60;
        }
    }

    public function getAdjustedAcceptableTerm()
    {
        $requestedAgeAtEot = $this->getRequestedAgeEOT();
        $maxAgeEot = $this->getMaxAgeEot();
        $termYears = $this->inputs['term_requested'] / 12;

        if ($requestedAgeAtEot <= $maxAgeEot) {
            return $this->inputs['term_requested'];
        } else {
            return ($termYears - ($requestedAgeAtEot - $maxAgeEot)) * 12;
        }
    }

    public function getFinalAcceptableTerm()
    {
        return min($this->getMaxTerm(), $this->getAdjustedAcceptableTerm());
    }

    public function getActualTerm()
    {
        return $this->getFinalAcceptableTerm();
    }

    public function getPaymentTerms()
    {
        return ($this->inputs['payment_terms'] == 'In Arrears') ? 0 : 1;
    }

    public function getMinimumBrokerFee()
    {
        return $this->constants['minimum_broker_fee'];
    }

    public function getMaximumBrokerFee()
    {
        return 1100 - $this->getTotalLenderFees();
    }

    public function getRequestedBrokerFee()
    {
        return $this->inputs['requested_broker_fee'];
    }

    public function getActualBrokerFee()
    {
        return min($this->getMaximumBrokerFee(), $this->getRequestedBrokerFee());
    }

    public function getRequestedResidual()
    {
        return $this->inputs['balloon_requested'];
    }

    public function getMaxAllowableResidual()
    {
        $balloonAllowableAmount = $this->getBalloonAllowableAmount();
        $nafBeforeFees = $this->getNafBeforeFees();

        return $nafBeforeFees * ($balloonAllowableAmount / 100);
    }

    public function getBalloonAllowableAmount()
    {
        if ($this->isBalloonAllowable()) {
            $age = $this->getAgeRow();
            $term = $this->getTermColumn();

            $result = DB::connection('quotes')->table('selfco_age_chart')
                ->where('age', $age)
                ->where('term', $term)
                ->first();

            if (! empty($result)) {
                return $result->rate;
            }
        }

        return 0;
    }

    public function isBalloonAllowable()
    {
        $basedOnAssetType = 'No';

        if ($this->inputs['asset_type'] == 'Motor Vehicle' ||
            $this->inputs['asset_type'] == 'Heavy Vehicles' ||
            $this->inputs['asset_type'] == 'Yellow Goods' ||
            $this->inputs['asset_type'] == 'Agricultural Machinery' ||
            $this->inputs['sub_asset_type'] == 'Material Handling - Fork Lifts, Scissor Lifts, etc') {
            $basedOnAssetType = 'Yes';
        }

        $basedOnAssetAge = ($this->getCurrentAssetAge() > 5) ? 'No' : 'Yes';

        return $basedOnAssetType == 'Yes' && $basedOnAssetAge == 'Yes';
    }

    public function getAgeRow()
    {
        $assetAge = $this->getCurrentAssetAge();

        switch ($assetAge) {
            case 0:
                return 'New';

            case 1:
                return '1 year';

            case 2:
                return '2 years';

            case 3:
                return '3 years';

            case 4:
                return '4 years';

            case 5:
                return '5 years';

            default:
                return null;
        }
    }

    public function getTermColumn()
    {
        return $this->getActualTerm();
    }

    public function getActualResidualAmount()
    {
        return min($this->getMaxAllowableResidual(), $this->getRequestedResidual());
    }

    public function getNafBeforeFees()
    {
        return $this->inputs['amount_required'];
    }

    public function getNaf()
    {
        return $this->getTotalLenderFees() + $this->getActualBrokerFee() + $this->getNafBeforeFees();
    }

    public function getRetailValue()
    {
        return ($this->inputs['vehicle_condition'] == 'New') ? $this->inputs['dealer_retail'] : $this->inputs['retail_value'];
    }

    public function getLtvOffRetail()
    {
        $retail = $this->getRetailValue();
        $naf = $this->getNaf();

        return ($retail < 1000) ? 0 : $naf / $retail;
    }

    public function getMaxAllowableLtv()
    {
        return $this->constants['max_allowable_ltv'];
    }

    public function getAssetCategories()
    {
        if ($this->inputs['asset_type'] == 'Motor Vehicle' ||
            $this->inputs['asset_type'] == 'Heavy Vehicles' ||
            $this->inputs['asset_type'] == 'Yellow Goods' ||
            $this->inputs['asset_type'] == 'Agricultural Machinery' ||
            $this->inputs['sub_asset_type'] == 'Medical Equipment' ||
            $this->inputs['sub_asset_type'] == 'Industrial Plant - Lathes, Presses, etc' ||
            $this->inputs['sub_asset_type'] == 'Material Handling - Fork Lifts, Scissor Lifts, etc') {
            $this->assetCategories['Primary'] = 1;
        }

        if ($this->inputs['sub_asset_type'] == 'Office Equipment - Copiers, Printers, etc' ||
            $this->inputs['sub_asset_type'] == 'Computer Hardware' ||
            $this->inputs['sub_asset_type'] == 'POS Systems' ||
            $this->inputs['sub_asset_type'] == 'Solar Equipment') {
            $this->assetCategories['Secondary'] = 2;
        }

        if ($this->inputs['sub_asset_type'] == 'Other - Not listed') {
            $this->assetCategories['Tertiary'] = 3;
        }

        return array_sum($this->assetCategories);
    }

    public function tierCalc()
    {
        $abn = $this->inputs['abn_registered_term'];
        $gst = $this->inputs['gst_registered_term'];
        $creditHistory = $this->inputs['credit_history'];
        $residentialStatus = $this->inputs['residential_status'];

        $tiers['A - Homeowner'] = 0;

        if ($abn >= 3 && $gst >= 3 && $creditHistory == 'No Infringements') {
            $tiers['A - Homeowner'] = $this->isHomeOwner() ? 1 : 0;
        }

        $tiers['B - Homeowner'] = 0;

        if ($abn >= 2 && $gst >= 2 && $creditHistory == 'No Infringements' && $tiers['A - Homeowner'] < 1) {
            $tiers['B - Homeowner'] = $this->isHomeOwner() ? 2 : 0;
        }

        $tiers['C - Homeowner'] = 0;

        if ($abn >= 1 && $gst >= 1 && $creditHistory == 'No Infringements' && $tiers['A - Homeowner'] < 1 && $tiers['B - Homeowner'] < 1) {
            $tiers['C - Homeowner'] = $this->isHomeOwner() ? 3 : 0;
        }

        $tiers['A - Renter'] = 0;

        if ($abn >= 3 && $gst >= 3 && $creditHistory == 'No Infringements') {
            $tiers['A - Renter'] = $this->isRenter() ? 4 : 0;
        }

        $tiers['B - Renter'] = 0;

        if ($abn >= 2 && $gst >= 2 && $creditHistory == 'No Infringements' && $tiers['A - Renter'] < 1) {
            $tiers['B - Renter'] = $this->isRenter() ? 5 : 0;
        }

        $tiers['C - Renter'] = 0;

        if ($abn >= 1 && $gst >= 1 && $creditHistory == 'No Infringements' && $tiers['A - Renter'] < 1 && $tiers['B - Renter'] < 1) {
            $tiers['C - Renter'] = $this->isRenter() ? 6 : 0;
        }

        // dd($tiers);

        return $tiers;
    }

    public function isRenter()
    {
        return ! $this->isHomeOwner();
    }

    public function isHomeOwner()
    {
        return in_array($this->inputs['residential_status'], ['Mortgage', 'Own Outright']) || $this->inputs['property_owner'] == 'Yes';
    }

    public function getTierResult()
    {
        $tiers = $this->tierCalc();
        array_multisort($tiers, SORT_DESC, SORT_NUMERIC);

        return (current($tiers) != 0) ? key($tiers) : null;
    }

    public function getBaseRate()
    {
        $subCategory = $this->getTierResult();

        switch ($this->getAssetCategories()) {
            case 1:
                $assetType = 'Primary';

                break;

            case 2:
                $assetType = 'Secondary';

                break;

            case 3:
                $assetType = 'Tertiary';

                break;

            default:
                $assetType = null;

                break;
        }

        $result = DB::connection('quotes')->table('selfco_base_rates')
            ->where('sub_category', $subCategory)
            ->where('asset_type', $assetType)
            ->first();

        if (! empty($result)) {
            return $result->rate + $this->getRateLoadings();
        }

        return 0;
    }

    public function getMaxLend()
    {
        $subCategory = $this->getTierResult();

        $result = DB::connection('quotes')->table('selfco_base_rates')
            ->where('sub_category', $subCategory)
            ->first();

        if (! empty($result)) {
            return (float) $result->max_lend;
        }

        return 0;
    }

    public function getRequestedRate()
    {
        return $this->inputs['requested_writing_rate'];
    }

    public function getWritingRate($category)
    {
        $baseRate = $this->getBaseRate();
        [$brokerageLoading, $multiplierRates] = $this->getBrokerageLoadingCategoryTables($category);
        $earnRateList = $this->getBrokerageLoadingTable($brokerageLoading, $multiplierRates);
        $earnRates = array_reverse($earnRateList);
        $requestedRate = $this->getRequestedRate();

        foreach ($earnRates as $rate) {
            if ($requestedRate >= $rate) {
                return $rate;
            }
        }

        return $baseRate;
    }

    public function getBrokerageLoading($category, $columnName)
    {
        [$brokerageLoading, $multiplierRates] = $this->getBrokerageLoadingCategoryTables($category);

        $this->getBrokerageLoadingTable($brokerageLoading, $multiplierRates);
        $writingRate = $this->getWritingRate($category);
        $key = array_search($writingRate, array_column($this->brokerageLoading, 'max_rate_to_customer'));
        $earnRates = array_keys($this->brokerageLoading);

        // dd($this->brokerageLoading);

        return $this->brokerageLoading[$earnRates[$key]][$columnName];
    }

    public function getBrokerageLoadingCategoryTables($category)
    {
        switch ($category) {
            case 'Naf Under $50,000':
                return [
                    [
                        '0.00' => [], '0.50' => [], '1.00' => [], '1.50' => [],
                        '2.00' => [], '2.50' => [], '3.00' => [], '3.50' => [],
                        '4.00' => [], '4.50' => [], '5.00' => [], '5.50' => [],
                        '6.00' => [], '6.50' => [], '7.00' => [], '7.50' => [],
                        '8.00' => [],
                    ],
                    [
                        '5.50' => 0.50, '6.00' => 0.50, '6.50' => 1.00,
                        '7.00' => 1.00, '7.50' => 1.50, '8.00' => 1.50,
                    ],
                ];

            case 'Naf Over $50,000':
                return [
                    [
                        '0.00' => [], '0.50' => [], '1.00' => [], '1.50' => [],
                        '2.00' => [], '2.50' => [], '3.00' => [], '3.50' => [],
                        '4.00' => [], '4.50' => [], '5.00' => [], '5.50' => [],
                        '6.00' => [],
                    ],
                    [
                        '4.50' => 0.50, '5.00' => 0.50,
                        '5.50' => 1.00, '6.00' => 1.00,
                    ],
                ];

            default:
                break;
        }
    }

    public function getBrokerageLoadingTable($brokerageLoading, $multiplierRates)
    {
        $baseRate = $this->getBaseRate();
        $naf = $this->getNaf();
        $nafBeforeFees = $this->getNafBeforeFees();
        $actualTerm = $this->getActualTerm();
        $paymentTerms = $this->getPaymentTerms();
        $actualResidualAmount = $this->getActualResidualAmount();
        $earnRateList = [];

        foreach ($brokerageLoading as $key => $value) {
            $earnRate = (float) $key;

            $this->brokerageLoading[$key]['max_earn_net_gst'] = $nafBeforeFees * ($earnRate / 100);
            $this->brokerageLoading[$key]['lender_rate'] = ($this->getLenderRateTable($key, $multiplierRates) + $baseRate);

            $this->brokerageLoading[$key]['max_earn_naf'] = $naf + $this->brokerageLoading[$key]['max_earn_net_gst'];
            $this->brokerageLoading[$key]['max_earn_payment'] = CommonHelper::pmt($this->brokerageLoading[$key]['lender_rate'] / 12, $actualTerm, $this->brokerageLoading[$key]['max_earn_naf'], $actualResidualAmount, $paymentTerms);

            $this->brokerageLoading[$key]['max_rate_to_customer'] = round(CommonHelper::rate($actualTerm, $this->brokerageLoading[$key]['max_earn_payment'], $naf, $actualResidualAmount, $paymentTerms) * 12, 2);

            if ($earnRate != 0) {
                $earnRateList[$key.'% Earn Rate'] = $this->brokerageLoading[$key]['max_rate_to_customer'];
            } else {
                $earnRateList['Base Rate'] = round($baseRate, 2);
            }
        }

        return $earnRateList;
    }

    public function getLenderRateTable($earnRateKey, $multiplierRates)
    {
        return (isset($multiplierRates[$earnRateKey])) ? $multiplierRates[$earnRateKey] : 0;
    }

    public function getRatesResult($category)
    {
        $rates[$category]['Lender Rate'] = $this->getBrokerageLoading($category, 'lender_rate');
        $rates[$category]['Requested Rate'] = $this->getRequestedRate();
        $rates[$category]['Writing Rate'] = $this->getWritingRate($category);
        $rates[$category]['Rate Lookup'] = $this->getWritingRate($category);
        $rates[$category]['Repayment'] = $this->getBrokerageLoading($category, 'max_earn_payment');
        $rates[$category]['Actual Brokrage EX GST'] = $this->getBrokerageLoading($category, 'max_earn_net_gst');

        return $rates;
    }

    public function getRateLoadings()
    {
        $assetCategory = $this->getAssetCategories();
        $requestedAgeEOT = $this->getRequestedAgeEOT();
        $naf = $this->getNaf();
        $assetAgeEot = $this->getCurrentAssetAge() + ($this->getActualTerm() / 12);
        $referenceRateLoadings = $this->referenceRateLoadings();

        $rateLoadings['Private Sales'] = ($this->inputs['vendor_type'] == 'Private Sale') ? $referenceRateLoadings['Private Sales'] : 0;
        $rateLoadings['Sale and Buyback'] = ($this->inputs['vendor_type'] == 'Sale & Buy Back') ? $referenceRateLoadings['Private Sales'] : 0;

        $rateLoadings['Over 20 years EOT'] = ($assetAgeEot > 20 && $this->inputs['sub_asset_type'] != 'Trailer (truck)')
                                                ? $referenceRateLoadings['Asset > 20 years EOT']
                                                : 0;

        $rateLoadings['Over 15 years EOT'] = ($assetAgeEot > 15 && $assetAgeEot < 21) ? $referenceRateLoadings['Asset > 15 Years EOT'] : 0;
        $rateLoadings['Over 10 years EOT'] = ($assetAgeEot > 10 && $assetAgeEot < 16) ? $referenceRateLoadings['Asset>10 years EOT'] : 0;
        $rateLoadings['Loan term <24 mths'] = ($this->getActualTerm() < 24) ? $referenceRateLoadings['Loan Term under 24 mths'] : 0;
        $rateLoadings['Loan term > 60 mths'] = ($this->getActualTerm() > 60) ? $referenceRateLoadings['Loan term > 60 months'] : 0;
        $rateLoadings['Prime Mover'] = ($this->inputs['sub_asset_type'] == 'Prime Mover') ? $referenceRateLoadings['Prime Movers'] : 0;
        $rateLoadings['ABN < 24 moths'] = ($this->inputs['abn_registered_term'] < 2) ? $referenceRateLoadings['ABN&GST <24 months'] : 0;

        return array_sum($rateLoadings);
    }

    public function getBrokerageCategory()
    {
        $naf = $this->getNaf();

        if ($naf <= 50000) {
            $category = 'Naf Under $50,000';
        } else {
            $category = 'Naf Over $50,000';
        }

        return $category;
    }

    public function getRates()
    {
        $category = $this->getBrokerageCategory();
        $rates = $this->getRatesResult($category);
        [$brokerageLoading, $multiplierRates] = $this->getBrokerageLoadingCategoryTables($category);
        $this->getBrokerageLoadingTable($brokerageLoading, $multiplierRates);

        $earnRateKeys = array_keys($this->brokerageLoading);
        $lastKey = count($this->brokerageLoading) - 1;

        return [
            'actual' => $this->getActualRates($rates[$category]['Lender Rate'], $rates[$category]['Writing Rate']),
            'base' => [
                'base-rate' => (float) $this->getBaseRate(),
                'customer-rate' => (float) $this->getBaseRate(),
            ],
            'max' => [
                'base-rate' => (float) $this->brokerageLoading[$earnRateKeys[$lastKey]]['lender_rate'],
                'customer-rate' => (float) $this->brokerageLoading[$earnRateKeys[$lastKey]]['max_rate_to_customer'],
            ],
        ];
    }

    public function getCommisionIncGST($type)
    {
        $category = $this->getBrokerageCategory();
        $rates = $this->getRatesResult($category);
        [$brokerageLoading, $multiplierRates] = $this->getBrokerageLoadingCategoryTables($category);
        $this->getBrokerageLoadingTable($brokerageLoading, $multiplierRates);

        switch ($type) {
            case 'actual':
                if (InputHelper::checkInputValue($this->inputs, 'requested_writing_rate')) {
                    return $rates[$category]['Actual Brokrage EX GST'] * 1.1;
                }

                return $this->getAsPercentageOrDollar()['brokerage_gst'] * 1.1;

            case 'base':
                return 0;

            case 'max':
                $earnRateKeys = array_keys($this->brokerageLoading);
                $lastKey = count($this->brokerageLoading) - 1;

                return $this->brokerageLoading[$earnRateKeys[$lastKey]]['max_earn_net_gst'] * 1.1;

            default:
                return 0;
        }
    }

    public function getMonthlyPayment($type, $rate)
    {
        $nper = $this->getActualTerm();

        if ($type == 'base') {
            $pv = -$this->getNaf();
        } else {
            $pv = -$this->getNaf() - ($this->getCommisionIncGST($type) / 1.1);
        }

        $fv = empty($this->getActualResidualAmount()) ? 0 : $this->getActualResidualAmount();

        if ($type == 'actual' && ! (InputHelper::checkInputValue($this->inputs, 'requested_writing_rate'))) {
            return $this->getAsPercentage()['payment'] + $this->constants['monthly_account_fee'];
        }

        return round((CommonHelper::pmt($rate / 12, $nper, -$pv, $fv, $this->getPaymentTerms()) + $this->constants['monthly_account_fee']), 2);
    }

    public function referenceRateLoadings()
    {
        $rateLoadings['Asset > 20 years EOT'] = 3;

        $rateLoadings['Private Sales'] = 1;

        $rateLoadings['Sale/Hireback'] = 2;

        $rateLoadings['Asset > 15 Years EOT'] = 2;

        $rateLoadings['Asset>10 years EOT'] = 1;

        $rateLoadings['ABN&GST <24 months'] = 2;

        $rateLoadings['Loan Term under 24 mths'] = 1;

        $rateLoadings['Loan term > 60 months'] = 1;

        $rateLoadings['Prime Movers'] = 1;

        return $rateLoadings;
    }

    private function getActualRates($lenderRate, $writingRate)
    {
        $baseRate = $this->getAsPercentage()['lender_rate'];
        $customerRate = $this->getAsPercentage()['customer_rate'];

        if (InputHelper::checkInputValue($this->inputs, 'requested_writing_rate')) {
            $baseRate = $lenderRate;
            $customerRate = $writingRate;
        }

        return [
            'base-rate' => (float) $baseRate,
            'customer-rate' => (float) $customerRate,
        ];
    }

    private function getAsPercentageOrDollar()
    {
        $variables = [];
        $nafBeforeFees = $this->getNafBeforeFees();

        $variables['max_brokerage'] = ($nafBeforeFees < 50000) ? 8 : 6;

        $variables['requested'] = ((InputHelper::checkInputValue($this->inputs, 'brokerage_amount')) ? $this->inputs['brokerage_amount'] / $nafBeforeFees : 0) * 100;

        $variables['actual'] = min($variables['max_brokerage'], $variables['requested']);

        $variables['rate_addon'] = $this->getRateAddOn($nafBeforeFees, $variables['actual']);

        $variables['brokerage_gst'] = $variables['actual'] / 100 * $this->getNafBeforeFees();

        return $variables;
    }

    private function getRateAddOn($nafBeforeFees, $actual)
    {
        if ($nafBeforeFees < 50000) {
            if ($actual > 7) {
                return 1.5;
            } elseif ($actual > 6) {
                return 1;
            } elseif ($actual > 5) {
                return 0.5;
            }
        } else {
            if ($actual > 5) {
                return 1;
            } elseif ($actual > 4) {
                return 0.5;
            }
        }

        return 0;
    }

    private function getAsPercentage()
    {
        $variables = [];
        $baseRate = $this->getBaseRate();
        $percentage = $this->getAsPercentageOrDollar();
        $finalTerm = $this->getFinalAcceptableTerm();
        $naf = $this->getNaf();
        $residualAmount = $this->getActualResidualAmount();
        $paymentTerms = $this->getPaymentTerms();

        $variables['lender_rate'] = $baseRate + $percentage['rate_addon'];

        $variables['naf_inc_brokerage'] = $naf + $percentage['brokerage_gst'];

        $variables['payment'] = CommonHelper::pmt($variables['lender_rate'] / 12, $finalTerm, $variables['naf_inc_brokerage'], $residualAmount, $paymentTerms);

        $variables['customer_rate'] = CommonHelper::rate($finalTerm, $variables['payment'], $naf, $residualAmount, $paymentTerms) * 12;

        return $variables;
    }
}
