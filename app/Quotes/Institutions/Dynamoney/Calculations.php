<?php

namespace App\Quotes\Institutions\Dynamoney;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use Illuminate\Support\Facades\DB;

class Calculations
{
    protected $inputs;

    protected $constants;

    protected $tiers;

    protected $rateChartSelection;

    protected $brokerageLoading;

    public function __construct($inputs, $constants)
    {
        $this->inputs = $inputs;
        $this->constants = $constants;
        $this->rateChartSelection = [
            'Tier 1' => 5,
            'Tier 2' => 1,
            'Tier 3' => 2,
            'Tier 4' => 3,
        ];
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

    public function getTotalActualFees()
    {
        if ($this->inputs['vendor_type'] == 'Private Sale'
            || $this->inputs['vendor_type'] == 'Sale & Buy Back'
            || $this->inputs['vendor_type'] == 'Refinance') {
            return $this->constants['private_sale_lease_back_chattel_mortgage'] + $this->constants['ppsr'];
        }

        return $this->constants['chattel_mortgage'] + $this->constants['ppsr'];
    }

    public function getMaxTerm()
    {
        $rateChart = $this->getRateChartSelection();
        $currentAssetAge = $this->getCurrentAssetAge();

        if ($rateChart == 1 || $rateChart == 5) {
            if ($currentAssetAge <= 8) {
                return 84;
            } elseif ($currentAssetAge == 9) {
                return 72;
            } elseif ($currentAssetAge >= 10) {
                return 60;
            }
        } else {
            return 60;
        }
    }

    public function getMaxAgeAtEndOfTerm()
    {
        $rateChart = $this->getRateChartSelection();

        if ($rateChart == 5) {
            return 15;
        } elseif (in_array($this->inputs['sub_asset_type'], ['Rigid Truck (> 4.5t)', 'Prime Mover', 'Trailer (truck)'])) {
            return 25;
        } elseif (in_array($this->inputs['sub_asset_type'], ['Crane', 'Material Handling - Fork Lifts, Scissor Lifts, etc', 'Bus'])
            || in_array($this->inputs['asset_type'], ['Yellow Goods', 'Agricultural Machinery'])) {
            return 20;
        } elseif (in_array($this->inputs['sub_asset_type'], ['Caravan', 'Camper Trailer', 'Industrial Plant - Lathes, Presses, etc', 'Medical Equipment'])) {
            return 15;
        } elseif ($this->inputs['sub_asset_type'] == 'Solar Equipment') {
            return 7;
        } elseif ($rateChart == 3 || $rateChart == 4) {
            return 5;
        }

        return 0;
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

    public function getBalloonAllowable()
    {
        $requestedAgeAtEot = $this->getRequestedAgeEOT();

        return ($requestedAgeAtEot > 12) ? 'No' : 'Yes';
    }

    public function getActualTerm()
    {
        return min($this->getMaxTerm(), $this->getAdjustedAcceptableTerm());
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

    public function getDepositPercentage()
    {
        if ($this->inputs['vehicle_purchase_price'] == 0) {
            return -1;
        } else {
            return ($this->inputs['deposit'] + $this->inputs['trade_in_amount'] - $this->inputs['payout_amount']) / $this->inputs['vehicle_purchase_price'];
        }
    }

    public function getMaxNafFullDoc()
    {
        $rateChartNumber = $this->getRateChartSelection();

        if ($rateChartNumber == 1) {
            return ($this->isPropertyOwner() == 'Yes') ? 1000000 : 250000;
        } elseif (in_array($rateChartNumber, [2, 3, 4])) {
            return ($this->isPropertyOwner() == 'Yes') ? 500000 : 250000;
        } else {
            return ($this->isPropertyOwner() == 'Yes') ? 1000000 : 250000;
        }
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
        $balloonAllowable = $this->getBalloonAllowable();
        $naf = $this->getNaf();
        $balloonAllowableRate = $this->getBalloonAllowableRate();

        return ($balloonAllowable == 'No') ? 0 : ($naf * ($balloonAllowableRate));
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
        $naf = $this->getNaf();

        return ($retail < 1000) ? 0 : $naf / $retail;
    }

    public function getMaxAllowableLtv()
    {
        return ($this->inputs['vendor_type'] == 'Dealer') ? 125 : 100;
    }

    public function getRateChartSelection()
    {
        $selections = [
            'Tier 2' => (in_array($this->inputs['asset_type'], [
                'Heavy Vehicles',
                'Yellow Goods',
                'Agricultural Machinery',
            ]) || in_array($this->inputs['sub_asset_type'], [
                'Material Handling - Fork Lifts, Scissor Lifts, etc',
                'Caravan',
                'Camper Trailer',
            ])) ? $this->rateChartSelection['Tier 2'] : 0,

            'Tier 3' => in_array($this->inputs['sub_asset_type'], [
                'Industrial Plant - Lathes, Presses, etc',
                'Solar Equipment',
                'Medical Equipment',
            ]) ? $this->rateChartSelection['Tier 3'] : 0,

            'Tier 4' => in_array($this->inputs['sub_asset_type'], [
                'Office Equipment - Copiers, Printers, etc',
                'Computer Hardware',
                'Other - Not listed',
            ]) ? $this->rateChartSelection['Tier 4'] : 0,

            'Tier 1' => $this->inputs['asset_type'] === 'Motor Vehicle' ? $this->rateChartSelection['Tier 1'] : 0,
        ];

        return array_sum($selections);
    }

    public function getMvRateRow()
    {
        $ageAtEot = $this->getRequestedAgeEOT();

        if ($ageAtEot <= 6) {
            return '0 - 6 years';
        } elseif ($ageAtEot > 6 && $ageAtEot <= 10) {
            return '7 - 10 years';
        } elseif ($ageAtEot > 10) {
            return '11 - 15 years';
        }
    }

    public function getPrimaryRateRow()
    {
        $ageAtEot = $this->getRequestedAgeEOT();

        if ($ageAtEot <= 7) {
            return '0 - 7 years';
        } elseif ($ageAtEot > 7 && $ageAtEot <= 10) {
            return '8 - 10 years';
        } elseif ($ageAtEot > 10 && $ageAtEot <= 15) {
            return '11 - 15 years';
        } elseif ($ageAtEot > 15) {
            return '16 - 25 years';
        }

        return 'n/a';
    }

    public function getRateRowLookup()
    {
        $rateChartNumber = $this->getRateChartSelection();
        $category = array_search($rateChartNumber, $this->rateChartSelection);
        $rateColumn = $this->inputs['vehicle_condition'];

        switch ($category) {
            case 'Tier 1':
                return [$category, $rateColumn, null];

            case 'Tier 2':
                return [$category, $rateColumn, null];

            case 'Tier 3':
                return ['Tier 3 and 4', $rateColumn, 'Tier 3'];

            case 'Tier 4':
                return ['Tier 3 and 4', $rateColumn, 'Tier 4'];

            default:
                return [];
        }
    }

    public function getBaseRate()
    {
        [$category, $term, $type] = $this->getRateRowLookup();

        $result = DB::connection('quotes')->table('grow_base_rates')
            ->where('category', $category)
            ->where('type', $type)
            ->where('term', $term)
            ->first();

        if (! empty($result)) {
            return $result->rate + $this->getRateLoadings();
        }

        return 0;
    }

    public function getLenderRate()
    {
        return $this->getBrokerageLoading('lender_rate', $minusStep = true);
    }

    public function getRequestedRate()
    {
        return $this->inputs['requested_writing_rate'];
    }

    public function getWritingRate()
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

    public function getLookupRate()
    {
        return $this->getWritingRate();
    }

    public function getRepayment()
    {
        return $this->getBrokerageLoading('max_earn_payment');
    }

    public function getActualBrokerageExGst()
    {
        return $this->getBrokerageLoading('max_earn_net_gst');
    }

    public function getBrokerageLoading($columnName, $minusStep = false)
    {
        $this->getBrokerageLoadingTable();
        $writingRate = $this->getWritingRate();
        $key = array_search($writingRate, array_column($this->brokerageLoading, 'max_rate_to_customer'));
        $earnRates = array_keys($this->brokerageLoading);

        if ($minusStep) {
            $rawKey = $key !== 0 ? $key - 1 : 0;

            return $this->brokerageLoading[$earnRates[$rawKey]][$columnName];
        }

        return $this->brokerageLoading[$earnRates[$key]][$columnName];
    }

    public function getBrokerageLoadingTable()
    {
        $baseRate = $this->getBaseRate();
        $nafBeforeFees = $this->getNafBeforeFees();
        $actualTerm = $this->getActualTerm();
        $paymentTerms = $this->getPaymentTerms();
        $actualResidualAmount = $this->getActualResidualAmount();
        $actualBrokerFee = $this->getActualBrokerFee();
        $naf = $this->getNaf();
        $earnRateList = [];
        $pv = -$naf + ($actualBrokerFee / 11);

        foreach ($this->brokerageLoading as $key => $value) {
            $earnRate = (float) $key;

            $this->brokerageLoading[$key]['max_earn_net_gst'] = ($nafBeforeFees * $earnRate) / 100;
            $this->brokerageLoading[$key]['lender_rate'] = ($this->getLenderRateTable($key) + $baseRate);

            $this->brokerageLoading[$key]['max_earn_naf'] = $naf + $this->brokerageLoading[$key]['max_earn_net_gst'] - $actualBrokerFee / 11;
            $this->brokerageLoading[$key]['max_earn_payment'] = CommonHelper::pmt($this->brokerageLoading[$key]['lender_rate'] / 12, $actualTerm, $this->brokerageLoading[$key]['max_earn_naf'], $actualResidualAmount, $paymentTerms);
            $this->brokerageLoading[$key]['max_rate_to_customer'] = round(CommonHelper::rate($actualTerm, $this->brokerageLoading[$key]['max_earn_payment'], -$pv, $actualResidualAmount, $paymentTerms) * 12, 2);

            if ($earnRate != 0) {
                $earnRateList[$key.'% Earn Rate'] = $this->brokerageLoading[$key]['max_rate_to_customer'];
            } else {
                $earnRateList['Base Rate'] = round($baseRate, 2);
            }
        }

        return $earnRateList;
    }

    public function getLenderRateTable($earnRateKey)
    {
        $rates = [
            '5.50' => 0.50,
            '6.00' => 0.50,
            '6.50' => 1.00,
            '7.00' => 1.00,
            '7.50' => 1.50,
            '8.00' => 1.50,
        ];

        return (isset($rates[$earnRateKey])) ? $rates[$earnRateKey] : 0;
    }

    public function getRateLoadings(): float
    {
        $creditScore = $this->inputs['credit_score_range'] ?? 0;

        $rateLoadings = [
            'Director Score < 500' => ($creditScore > 0 && $creditScore < 500)
                ? $this->constants['rate_loadings']['Director Score < 500']
                : 0,
            'Private Sale' => in_array($this->inputs['vendor_type'], ['Private Sale', 'Sale & Buy Back'])
                ? $this->constants['rate_loadings']['Private Sale']
                : 0,
            'Non-property owner' => $this->isPropertyOwner() === 'No'
                ? $this->constants['rate_loadings']['Non-property owner']
                : 0,
            'ABN/GST age < 24 months' => ($this->inputs['abn_registered_term'] < 2 || $this->inputs['gst_registered_term'] < 2)
                ? $this->constants['rate_loadings']['ABN/GST age < 24 months']
                : 0,
            'Paid adverse' => ($this->inputs['credit_history'] != 'No Infringements')
                ? $this->constants['rate_loadings']['Paid adverse']
                : 0,
            'Tier 1 and 2 Age Loadings' => $this->tierOneAndTwoLoading(),
        ];

        return array_sum($rateLoadings);
    }

    public function isPropertyOwner()
    {
        return (in_array($this->inputs['residential_status'], ['Own Outright', 'Mortgage']) || $this->inputs['property_owner'] == 'Yes') ? 'Yes' : 'No';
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
                'base-rate' => (float) $requestedWritingRate ? $this->getLenderRate() : $percentageB['lender_rate'],
                'customer-rate' => (float) $requestedWritingRate ? $this->getWritingRate() : $percentageB['customer_rate'],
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
        $percentageA = $this->getAsPercentageA();

        switch ($type) {
            case 'actual':
                return (InputHelper::checkInputValue($this->inputs, 'requested_writing_rate')) ? $this->getActualBrokerageExGst() * 1.1 : $percentageA['brokerage'] * 1.1;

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
        $pv = 0;

        if (! InputHelper::checkInputValue($this->inputs, 'requested_writing_rate')) {
            $percentageB = $this->getAsPercentageB();

            if ($type == 'actual') {
                return $percentageB['payment'];
            }
        }

        $nper = $this->getActualTerm();
        $paymentTerms = 1;
        $fv = empty($this->getActualResidualAmount()) ? 0 : $this->getActualResidualAmount();

        switch ($type) {
            case 'actual':
                $pv = -$this->getNaf() - ($this->getCommisionIncGST($type) / 1.1) + ($this->getActualBrokerFee() / 11);
                $paymentTerms = $this->getPaymentTerms();

                break;

            case 'base':
                $pv = -$this->getNaf() - ($this->getCommisionIncGST($type)) + ($this->getActualBrokerFee() / 11);

                break;

            case 'max':
                $pv = -$this->getNaf() - ($this->getCommisionIncGST($type) / 1.1) + ($this->getActualBrokerFee() / 11);

                break;
        }

        return round((CommonHelper::pmt($rate / 12, $nper, -$pv, $fv, $paymentTerms) + $this->constants['monthly_account_fee']), 2);
    }

    public function getBalloonAllowableRate()
    {
        $result = DB::connection('quotes')->table('dynamoney_allowable_balloon')
            ->where('row', $this->getBalloonRow())
            ->where('column', $this->getBalloonColumn())
            ->first();

        if (! empty($result)) {
            return $result->rate;
        }

        return 0;
    }

    public function getActualAgeAndTerm()
    {
        return $this->constants['vehicle_age'] + ($this->getActualTerm() / 12);
    }

    private function tierOneAndTwoLoading()
    {
        $vehicleAge = $this->getActualAgeAndTerm();

        if (in_array($this->getRateChartSelection(), [5, 1])) {
            if ($vehicleAge < 8) {
                return 0;
            }

            if ($vehicleAge > 7 && $vehicleAge <= 10) {
                return 1;
            }

            if ($vehicleAge <= 15) {
                return 2.5;
            } else {
                return 3.75;
            }
        }

        return 0;
    }

    private function getAsPercentageA()
    {
        $variables = [];
        $nafBeforeFees = $this->inputs['amount_required'];

        $variables['max_brokerage'] = .08;

        $variables['requested'] = (InputHelper::checkInputValue($this->inputs, 'brokerage_amount')) ? $this->inputs['brokerage_amount'] / $nafBeforeFees : 0;

        $variables['actual'] = min($variables['max_brokerage'], $variables['requested']);

        $variables['rate_addon'] = $this->getRateAddOn($variables['actual'] * 100);

        $variables['brokerage'] = ($variables['actual'] * $nafBeforeFees);

        return $variables;
    }

    private function getRateAddOn($actual)
    {
        if ($actual > 7) {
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
        $baseRate = $this->getBaseRate();
        $percentage = $this->getAsPercentageA();
        $actualTerm = $this->getActualTerm();
        $residualAmount = $this->getActualResidualAmount();
        $paymentTerms = $this->getPaymentTerms();
        $naf = $this->getNaf();
        $actualBrokerFee = $this->getActualBrokerFee();
        $pv = -$naf + ($actualBrokerFee / 11);

        $variables['lender_rate'] = $baseRate + $percentage['rate_addon'];

        $variables['naf_inc_brokerage'] = ($naf + $percentage['brokerage']) - ($actualBrokerFee / 11);

        $variables['payment'] = CommonHelper::pmt($variables['lender_rate'] / 12, $actualTerm, $variables['naf_inc_brokerage'], $residualAmount, $paymentTerms) + $this->constants['monthly_account_fee'];

        $variables['customer_rate'] = CommonHelper::rate($actualTerm, $variables['payment'], -$pv, $residualAmount, $paymentTerms) * 12;

        return $variables;
    }

    private function getBalloonRow()
    {
        $chart = $this->getRateChartSelection();

        switch ($chart) {
            case 5:
                return 'Tier 1';

            case 1:
                return 'Tier 2';

            case 2:
                return 'Tier 3';

            case 3:
                return 'Tier 4';

            default:
                return null;
        }
    }

    private function getBalloonColumn()
    {
        $actualTerm = $this->getActualTerm();

        if ($actualTerm <= 24) {
            return '24';
        } elseif ($actualTerm <= 36) {
            return '36';
        } elseif ($actualTerm <= 48) {
            return '48';
        } elseif ($actualTerm <= 60) {
            return '60';
        } elseif ($actualTerm <= 72) {
            return '72';
        } elseif ($actualTerm <= 84) {
            return '84';
        }

        return null;
    }
}
