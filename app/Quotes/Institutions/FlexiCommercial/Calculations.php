<?php

namespace App\Quotes\Institutions\FlexiCommercial;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use Illuminate\Support\Facades\DB;

class Calculations
{
    protected $inputs;

    protected $constants;

    protected $rateChartSelection;

    protected $brokerageLoading;

    protected $isFlexiAssistDeal;

    public function __construct($inputs, $constants)
    {
        $this->inputs = $inputs;
        $this->constants = $constants;
        $this->rateChartSelection = [
            'Primary' => 0,
            'Secondary' => 0,
            'Tertiary' => 0,
        ];
        $this->brokerageLoading = [];
        $this->isFlexiAssistDeal = 'No';
    }

    public function getTotalActualFees()
    {
        $actualFee = ($this->inputs['vendor_type'] == 'Private Sale' || $this->inputs['vendor_type'] == 'Sale & Buy Back') ? $this->getPrivateLeaseChattelMorgageLenderFee() : $this->getChattelMorgageLenderFee();

        return $this->constants['ppsr'] + $actualFee;
    }

    public function getMaxAgeAtEndOfTerm()
    {
        $rateChartNumber = $this->getRateChartSelection();

        if ($rateChartNumber != 1) {
            return 5;
        } elseif ($this->inputs['sub_asset_type'] != 'Trailer (truck)') {
            return 20;
        } else {
            return 30;
        }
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

    public function getAdjustedAcceptableTerm()
    {
        $requestedAgeAtEot = $this->getRequestedAgeEOT();
        $maxAgeAtEndOfTerm = $this->getMaxAgeAtEndOfTerm();
        $termYears = $this->inputs['term_requested'] / 12;

        if ($requestedAgeAtEot <= $maxAgeAtEndOfTerm) {
            return $this->inputs['term_requested'];
        } else {
            return ($termYears - ($requestedAgeAtEot - $maxAgeAtEndOfTerm)) * 12;
        }
    }

    public function getActualTerm()
    {
        if ($this->isFlexiAssistDeal == 'Yes') {
            return min($this->getAdjustedAcceptableTerm(), $this->constants['max_term_flexiassist']);
        }

        return $this->getAdjustedAcceptableTerm();
    }

    public function getPaymentTerms()
    {
        return $this->constants['payment_terms'];
    }

    public function getMinimumBrokerFee()
    {
        return $this->constants['minimum_broker_fee'];
    }

    public function getMaximumBrokerFee()
    {
        return $this->constants['maximum_broker_fee'];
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
        $rateChartNumber = $this->getRateChartSelection();
        $naf = $this->getNaf();
        $requestedAgeEOT = $this->getRequestedAgeEOT();

        if ($rateChartNumber == 2
            || $rateChartNumber == 3
            || $this->isFlexiAssistDeal == 'Yes'
        ) {
            return 0;
        } else {
            return ($requestedAgeEOT <= 7) ? $naf * 0.30 : 0;
        }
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
        return $this->getTotalActualFees() + $this->getActualBrokerFee() + $this->getNafBeforeFees();
    }

    public function getRetailValue()
    {
        return ($this->inputs['vehicle_condition'] == 'New') ? $this->inputs['dealer_retail'] : $this->inputs['retail_value'];
    }

    public function getLtvOffRetail()
    {
        $retail = $this->getRetailValue();
        $nafBeforeFees = $this->getNafBeforeFees();

        return ($retail < 1000) ? 0 : $nafBeforeFees / $retail;
    }

    public function getMaxAllowableLtv()
    {
        return $this->constants['max_allowable_ltv'];
    }

    public function getMaxTermPrimary()
    {
        return $this->constants['max_term_primary'];
    }

    public function getMaxTermSecondaryTertiary()
    {
        return $this->constants['max_term_secondary_tertiary'];
    }

    public function getMaxAgeEndTermPrimary()
    {
        return $this->constants['max_age_end_term_primary'];
    }

    public function getMaxAgeEndTermTrailers()
    {
        return $this->constants['max_age_end_term_trailers'];
    }

    public function getRateChartSelection()
    {
        if ($this->inputs['asset_type'] == 'Heavy Vehicles' ||
            $this->inputs['asset_type'] == 'Yellow Goods' ||
            $this->inputs['asset_type'] == 'Agricultural Machinery' ||
            $this->inputs['sub_asset_type'] == 'Material Handling - Fork Lifts, Scissor Lifts, etc' ||
            $this->inputs['asset_type'] == 'Motor Vehicle') {
            $this->rateChartSelection['Primary'] = 1;
        }

        if ($this->inputs['sub_asset_type'] == 'Medical Equipment' ||
            $this->inputs['sub_asset_type'] == 'Industrial Plant - Lathes, Presses, etc') {
            $this->rateChartSelection['Secondary'] = 2;
        }

        if ($this->inputs['sub_asset_type'] == 'Computer Hardware' ||
            $this->inputs['sub_asset_type'] == 'Office Equipment - Copiers, Printers, etc' ||
            $this->inputs['sub_asset_type'] == 'Other - Not listed' ||
            $this->inputs['sub_asset_type'] == 'Solar Equipment' ||
            $this->inputs['sub_asset_type'] == 'POS Systems') {
            $this->rateChartSelection['Tertiary'] = 3;
        }

        return array_sum($this->rateChartSelection);
    }

    public function getAmountFinancedRange()
    {
        $naf = $this->getNafBeforeFees();

        if ($naf >= 10000 && $naf <= 20000) {
            return '$10,000 - $20,000';
        } elseif ($naf > 20000 && $naf <= 50000) {
            return '$20,001.00 - $50,000';
        } elseif ($naf > 50000 && $naf <= 150000) {
            return '$50,001.00 - $150,000';
        } elseif ($naf > 150000) {
            return '$150,001.00 Plus';
        } else {
            return 'N/A';
        }
    }

    public function getRateRowLookup()
    {
        $rateChartNumber = $this->getRateChartSelection();
        $category = array_search($rateChartNumber, $this->rateChartSelection);

        return $category;
    }

    public function getBaseRate()
    {
        $category = $this->getRateRowLookup();
        $amountFinancedRange = $this->getAmountFinancedRange();
        $rateChartNumber = $this->getRateChartSelection();
        $rateLoadings = $this->getRateLoadings();

        if ($this->flexPremiumRules() == 'Yes') {
            return $this->premiumBaseRate() + $rateLoadings;
        }

        // Flexi Assist
        if ($this->isFlexiAssistDeal == 'Yes') {
            $category = 'Flexi Assist';

            if (in_array($rateChartNumber, [1, 2])) {
                $amountFinancedRange = 'Primary & Secondary';
            } else {
                $amountFinancedRange = 'Tertiary';
            }
        }

        $result = DB::connection('quotes')->table('flexicomm_base_rates')
            ->where('category', $category)
            ->where('amount_financed_range', $amountFinancedRange)
            ->first();

        if ($this->isFlexiAssistDeal == 'Yes') {
            if (! empty($result)) {
                return $result->rate + $this->privateSaleLoading();
            }
        }

        if (! empty($result)) {
            return $result->rate + $rateLoadings;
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
                        '4.50' => 0.50,
                        '5.00' => 0.50,
                        '5.50' => 1.00,
                        '6.00' => 1.00,
                    ],
                ];

            case 'Prime':
                return [
                    [
                        '0.00' => [], '0.50' => [], '1.00' => [], '1.50' => [],
                        '2.00' => [], '2.50' => [], '3.00' => [],
                    ],
                    [],
                ];

            default:
                break;
        }
    }

    public function getBrokerageLoadingTable($brokerageLoading, $multiplierRates)
    {
        $baseRate = $this->getBaseRate();
        $nafBeforeFees = $this->getNafBeforeFees();
        $actualTerm = $this->getActualTerm();
        $paymentTerms = $this->getPaymentTerms();
        $actualResidualAmount = $this->getActualResidualAmount();
        $earnRateList = [];

        foreach ($brokerageLoading as $key => $value) {
            $earnRate = (float) $key;

            $this->brokerageLoading[$key]['max_earn_net_gst'] = $nafBeforeFees * ($earnRate / 100);
            $this->brokerageLoading[$key]['lender_rate'] = ($this->getLenderRateTable($key, $multiplierRates) + $baseRate);

            $this->brokerageLoading[$key]['max_earn_naf'] = $nafBeforeFees + $this->brokerageLoading[$key]['max_earn_net_gst'];
            $this->brokerageLoading[$key]['max_earn_payment'] = CommonHelper::pmt($this->brokerageLoading[$key]['lender_rate'] / 12, $actualTerm, $this->brokerageLoading[$key]['max_earn_naf'], $actualResidualAmount, $paymentTerms);

            $this->brokerageLoading[$key]['max_rate_to_customer'] = round(CommonHelper::rate($actualTerm, $this->brokerageLoading[$key]['max_earn_payment'], $nafBeforeFees, $actualResidualAmount, $paymentTerms) * 12, 2);

            if ($earnRate != 0) {
                $earnRateList[$key.'% Earn Rate'] = $this->brokerageLoading[$key]['max_rate_to_customer'];
            } else {
                $earnRateList['Base Rate'] = round($baseRate, 2);
            }
        }

        // dd($this->brokerageLoading);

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
        $rates[$category]['Lookup Rate'] = $this->getWritingRate($category);
        $rates[$category]['Actual Brokrage EX GST'] = $this->getBrokerageLoading($category, 'max_earn_net_gst');

        return $rates;
    }

    public function getRateLoadings()
    {
        $actualTerm = $this->getActualTerm();
        $requestedAgeEOT = $this->getRequestedAgeEOT();
        $residentialStatus = $this->inputs['residential_status'];

        $rateLoadings['Prime mover'] = ($this->inputs['sub_asset_type'] == 'Prime Mover') ? 1.00 : 0;
        $rateLoadings['Private Sales'] = $this->privateSaleLoading();
        $rateLoadings['10-15 years EOT'] = ($requestedAgeEOT <= 15 && $requestedAgeEOT >= 10) ? 1.00 : 0;
        $rateLoadings['Not Asset Backed'] = (! in_array($residentialStatus, ['Mortgage', 'Own Outright']) && $this->inputs['property_owner'] != 'Yes') ? 1.25 : 0;
        $rateLoadings['Term <24 months'] = ($actualTerm < 24) ? 1.00 : 0;
        $rateLoadings['Term > 60 months'] = ($actualTerm > 60) ? 1.25 : 0;
        $rateLoadings['Over 15 years EOT'] = ($requestedAgeEOT > 15) ? 2.00 : 0;

        return array_sum($rateLoadings);
    }

    public function getBrokerageCategory()
    {
        $naf = $this->getNaf();

        if ($this->flexPremiumRules() == 'Yes') {
            $category = 'Prime';
        } elseif ($naf <= 50000) {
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

        $requestedWritingRate = InputHelper::checkInputValue($this->inputs, 'requested_writing_rate');
        $percentageB = $this->getAsPercentageB();

        $isPrime = $this->flexPremiumRules();

        return [
            'actual' => [
                'base-rate' => (float) ($requestedWritingRate) ? $rates[$category]['Lender Rate'] : $percentageB['lender_rate'],
                'customer-rate' => (float) ($requestedWritingRate) ? $rates[$category]['Writing Rate'] : $percentageB['customer_rate'],
            ],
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
                return (InputHelper::checkInputValue($this->inputs, 'requested_writing_rate'))
                    ? $rates[$category]['Actual Brokrage EX GST'] * 1.1
                    : $this->getAsPercentageA()['brokerage_gst'] * 1.1;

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
            $pv = -$this->getNaf() - ($this->getCommisionIncGST($type)) + ($this->getActualBrokerFee() / 11);
        } else {
            $pv = -$this->getNaf() - ($this->getCommisionIncGST($type) / 1.1) + ($this->getActualBrokerFee() / 11);
        }

        $fv = empty($this->getActualResidualAmount()) ? 0 : $this->getActualResidualAmount();

        return round((CommonHelper::pmt($rate / 12, $nper, -$pv, $fv, $this->getPaymentTerms()) + $this->constants['monthly_account_fee']), 2);
    }

    public function getChattelMorgageLenderFee()
    {
        return ($this->isFlexiAssistDeal == 'Yes') ? 600 : 495;
    }

    public function getPrivateLeaseChattelMorgageLenderFee()
    {
        return ($this->isFlexiAssistDeal == 'Yes') ? 900 : 745;
    }

    public function flexiAssistDealRule($knockoutSummary)
    {
        $ruleFail = 0;

        // credit score
        if (! ($this->inputs['credit_score_range'] == 0
            || $this->inputs['credit_score_range'] >= 300
            || empty($this->inputs['credit_score_range']))
        ) {
            $ruleFail++;
        }

        // loan amount
        if ($this->inputs['amount_required'] > 150000) {
            $ruleFail++;
        }

        // Max term 60 months

        // ABN and GST 2 years
        if ($this->inputs['gst_registered_term'] < 2) {
            $ruleFail++;
        }

        // Full Doc Only
        if ($this->inputs['business_income_verification_method'] != 'Full Documentation') {
            $ruleFail++;
        }

        // Property owner, or 20% deposit
        if ($this->inputs['amount_required'] >= 50000) {
            if (! ((in_array($this->inputs['residential_status'], ['Mortgage', 'Own Outright']))
                || $this->inputs['property_owner'] == 'Yes'
                || $this->getDepositPercentage() >= .20)
            ) {
                $ruleFail++;
            }
        }

        if (array_search('Fail', $knockoutSummary)) {
            if ($ruleFail === 0) {
                $this->isFlexiAssistDeal = 'Yes';

                return 'Yes';
            }
        }

        $this->isFlexiAssistDeal = 'No';

        return 'No';
    }

    public function flexPremiumRules()
    {
        $ruleFail = 0;
        $rateChartNumber = $this->getRateChartSelection();

        // Asset Type
        if ($this->inputs['sub_asset_type'] == 'Prime Mover'
            || ! in_array($rateChartNumber, [1, 2])
        ) {
            $ruleFail++;
        }

        // Asset Age
        if ($rateChartNumber == 1) {
            if ($this->getCurrentAssetAge() > 6) {
                $ruleFail++;
            }
        } else {
            if ($rateChartNumber == 2) {
                if ($this->getCurrentAssetAge() > 4) {
                    $ruleFail++;
                }
            } else {
                $ruleFail++;
            }
        }

        // Business Length
        if ($this->inputs['gst_registered_term'] < 4) {
            $ruleFail++;
        }

        // Business Length
        if ($this->getNafBeforeFees() < 50000) {
            $ruleFail++;
        }

        if ($ruleFail === 0) {
            return 'Yes';
        }

        return 'No';
    }

    public function premiumBaseRate()
    {
        $rateChartNumber = $this->getRateChartSelection();
        $amountFinancedRange = '';

        if ($rateChartNumber == 1) {
            if ($this->getNafBeforeFees() <= 100000) {
                $amountFinancedRange = 'Primary - 50k-100k';
            } else {
                $amountFinancedRange = 'Primary - 100k Plus';
            }
        } elseif ($rateChartNumber == 2) {
            if ($this->getNafBeforeFees() <= 100000) {
                $amountFinancedRange = 'Secondary - 50k-100k';
            } else {
                $amountFinancedRange = 'Secondary - 100k Plus';
            }
        }

        $result = DB::connection('quotes')->table('flexicomm_base_rates')
            ->where('category', 'Flexi Premium')
            ->where('amount_financed_range', $amountFinancedRange)
            ->first();

        if (! empty($result)) {
            return $result->rate;
        }

        return 0;
    }

    private function privateSaleLoading()
    {
        return ($this->inputs['vendor_type'] == 'Private Sale' || $this->inputs['vendor_type'] == 'Sale & Buy Back' || $this->inputs['vendor_type'] == 'Refinance') ? 1.00 : 0;
    }

    private function getAsPercentageA()
    {
        $variables = [];
        $nafBeforeFees = $this->getNafBeforeFees();

        $variables['max_brokerage'] = $this->getMaxBrokerage();

        $variables['requested'] = ((InputHelper::checkInputValue($this->inputs, 'brokerage_amount')) ? $this->inputs['brokerage_amount'] / $nafBeforeFees : 0) * 100;

        $variables['actual'] = min($variables['max_brokerage'], $variables['requested']);

        $variables['rate_addon'] = $this->getRateAddOn($nafBeforeFees, $variables['actual']);

        $variables['brokerage_gst'] = $variables['actual'] / 100 * $nafBeforeFees;

        return $variables;
    }

    private function getMaxBrokerage()
    {
        if ($this->flexPremiumRules() == 'Yes') {
            return 3;
        } else {
            return ($this->getNafBeforeFees() <= 50000) ? 8 : 6;
        }
    }

    private function getRateAddOn($nafBeforeFees, $actual)
    {
        if ($nafBeforeFees <= 50000) {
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

    private function getAsPercentageB()
    {
        $variables = [];
        $percentage = $this->getAsPercentageA();
        $baseRate = $this->getBaseRate();
        $actualTerm = $this->getActualTerm();
        $nafBeforeFees = $this->getNafBeforeFees();
        $residualAmount = $this->getActualResidualAmount();
        $paymentTerms = $this->getPaymentTerms();

        $variables['lender_rate'] = $baseRate + $percentage['rate_addon'];

        $variables['naf_inc_brokerage'] = $percentage['brokerage_gst'] + $nafBeforeFees;

        $variables['payment'] = CommonHelper::pmt($variables['lender_rate'] / 12, $actualTerm, $variables['naf_inc_brokerage'], $residualAmount, $paymentTerms);

        $variables['customer_rate'] = round(CommonHelper::rate($actualTerm, $variables['payment'], $nafBeforeFees, $residualAmount, $paymentTerms) * 12, 2);

        return $variables;
    }
}
