<?php

namespace App\Quotes\Institutions\SelfcoLeasing;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Models\Rates\SelfcoBaseRate;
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

    public function getMaxAgeEotAsset(): int
    {
        $subAssetType = $this->inputs['sub_asset_type'] ?? '';
        $assetType = $this->inputs['asset_type'] ?? '';

        return match (true) {
            in_array($subAssetType, ['POS Systems', 'Solar Equipment', 'Other - Not Listed', 'Office Equipment - Copiers, Printers, etc', 'Computer Hardware']) => 5,
            in_array($subAssetType, ['Prime Mover', 'Rigid Truck (> 4.5t)', 'Crane']) || in_array($assetType, ['Agricultural Machinery', 'Yellow Goods']) => 25,
            in_array($subAssetType, ['Medical Equipment', 'Bus']) || $assetType === 'Motor Vehicle' => 15,
            in_array($subAssetType, ['Material Handling - Fork Lifts, Scissor Lifts, etc', 'Industrial Pant - Lathes,Presses, etc']) => 20,
            $subAssetType === 'Trailer (truck)' => 30,
            default => 0
        };
    }

    public function getMaxAgeEotTier(): int
    {
        return $this->getNaf() > 150000 ? 15 : 30;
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

    public function getActualAgeEOT(): int
    {
        return $this->getCurrentAssetAge() + ($this->getActualTerm() / 12);
    }

    public function getDepositPercentage()
    {
        if ($this->inputs['vehicle_purchase_price'] == 0) {
            return -1;
        } else {
            return ($this->inputs['deposit'] + $this->inputs['trade_in_amount'] - $this->inputs['payout_amount']) / $this->inputs['vehicle_purchase_price'];
        }
    }

    public function getMaxTerm(): int
    {
        $assetCategory = $this->getAssetCategories();

        if ($assetCategory != 1) {
            return 60;
        } elseif ($assetCategory === 1 && $this->getRequestedAgeEOT() < 11 && $this->isPropertyOwner()) {
            return 84;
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
        return 1100;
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

    public function getMaxAllowableResidual(): float
    {
        $actualAgeEOT = $this->getActualAgeEOT();
        $nafBeforeFees = $this->getNafBeforeFees();

        if ($this->isMotorVehicle()) {
            if ($actualAgeEOT > 5) {
                return 0.0;
            }

            return match (true) {
                $actualAgeEOT < 3 => $nafBeforeFees * 0.5,
                $actualAgeEOT < 5 => $nafBeforeFees * 0.4,
                default => $nafBeforeFees * 0.3,
            };
        }

        return match (true) {
            $actualAgeEOT < 3 => $nafBeforeFees * 0.5,
            $actualAgeEOT < 5 => $nafBeforeFees * 0.4,
            $actualAgeEOT < 8 => $nafBeforeFees * 0.3,
            default => $nafBeforeFees * 0.2,
        };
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
        if ($this->getMaxAllowableResidual()) {
            return min($this->getMaxAllowableResidual(), $this->getRequestedResidual());
        }

        return $this->getRequestedResidual();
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

    public function getAssetCategories(): int
    {
        $assetType = $this->inputs['asset_type'];
        $subAssetType = $this->inputs['sub_asset_type'];

        $categories = [
            'Primary' => in_array($assetType, ['Motor Vehicle', 'Heavy Vehicles', 'Yellow Goods', 'Agricultural Machinery']) ||
                         in_array($subAssetType, ['Medical Equipment', 'Industrial Plant - Lathes, Presses, etc', 'Material Handling - Fork Lifts, Scissor Lifts, etc', 'Caravan', 'Motorhome', 'Camper Trailer']) ? 1 : 0,

            'Secondary' => in_array($subAssetType, ['Office Equipment - Copiers, Printers, etc', 'Computer Hardware', 'POS Systems', 'Solar Equipment']) ? 2 : 0,
            'Tertiary' => $subAssetType === 'Other - Not listed' ? 3 : 0,
        ];

        return array_sum($categories);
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

    public function getBaseRate(): float
    {
        $rate = SelfcoBaseRate::where([
            'asset_type' => $this->getRow(),
            'naf_range' => $this->getRateRow(),
        ])->value('rate') ?: 0;

        return $rate > 0 ? $rate + $this->getRateLoadings() : 0;
    }

    public function getRequestedRate(): float
    {
        return $this->inputs['requested_writing_rate'] ?: 0;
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

    public function getBrokerageLoading(string $columnName)
    {
        $this->getBrokerageLoadingTable();
        $writingRate = $this->getWritingRate();
        $key = array_search($writingRate, array_column($this->brokerageLoading, 'max_rate_to_customer'));
        $earnRates = array_keys($this->brokerageLoading);

        return $this->brokerageLoading[$earnRates[$key]][$columnName];
    }

    public function getBrokerageLoadingTable(): array
    {
        $baseRate = $this->getBaseRate();
        $naf = $this->getNaf();
        $nafBeforeFees = $this->getNafBeforeFees();
        $actualTerm = $this->getActualTerm();
        $paymentTerms = $this->getPaymentTerms();
        $actualResidualAmount = $this->getActualResidualAmount();

        return collect($this->constants['brokerageLoadings'])->mapWithKeys(function ($value, $key) use (
            $baseRate, $naf, $nafBeforeFees, $actualTerm, $paymentTerms, $actualResidualAmount
        ) {
            $earnRate = (float) $key;
            $maxEarnNetGst = $nafBeforeFees * ($earnRate / 100);
            $lenderRate = ($this->constants['multiplierRates'][$key] ?? 0) + $baseRate;
            $maxEarnNaf = $naf + $maxEarnNetGst;
            $maxEarnPayment = CommonHelper::pmt($lenderRate / 12, $actualTerm, $maxEarnNaf, $actualResidualAmount, $paymentTerms);
            $maxRateToCustomer = round(CommonHelper::rate($actualTerm, $maxEarnPayment, $naf, $actualResidualAmount, $paymentTerms) * 12, 2);

            $this->brokerageLoading[$key] = [
                'max_earn_net_gst' => $maxEarnNetGst,
                'lender_rate' => $lenderRate,
                'max_earn_naf' => $maxEarnNaf,
                'max_earn_payment' => $maxEarnPayment,
                'max_rate_to_customer' => $maxRateToCustomer,
            ];

            return ["{$key}% Earn Rate" => $maxRateToCustomer];
        })->toArray();
    }

    public function getRatesResult()
    {
        $rates['Lender Rate'] = $this->getBrokerageLoading('lender_rate');
        $rates['Requested Rate'] = $this->getRequestedRate();
        $rates['Writing Rate'] = $this->getWritingRate();
        $rates['Rate Lookup'] = $this->getWritingRate();
        $rates['Repayment'] = $this->getBrokerageLoading('max_earn_payment');
        $rates['Actual Brokrage EX GST'] = $this->getBrokerageLoading('max_earn_net_gst');

        return $rates;
    }

    public function getRateLoadings(): float
    {
        $assetAgeEot = $this->getCurrentAssetAge() + ($this->getActualTerm() / 12);

        return collect([
            'Private Sales' => $this->inputs['vendor_type'] === 'Private Sale' ? 'Private Sales' : null,
            'Sale and Buyback' => $this->inputs['vendor_type'] === 'Sale & Buy Back' ? 'Sale/Hireback' : null,
            'Over 20 years EOT' => ($assetAgeEot > 20 && $this->inputs['sub_asset_type'] !== 'Trailer (truck)') ? 'Asset > 20 years EOT' : null,
            'Over 15 years EOT' => ($assetAgeEot > 15 && $assetAgeEot <= 20) ? 'Asset > 15 Years EOT' : null,
            'Over 10 years EOT' => ($assetAgeEot > 10 && $assetAgeEot <= 15) ? 'Asset > 10 years EOT' : null,
            'Loan Term > 60 months' => $this->getActualTerm() > 60 ? 'Loan Term > 60 months' : null,
            'Prime Mover' => $this->inputs['sub_asset_type'] === 'Prime Mover' ? 'Prime Movers' : null,
            'ABN < 24 months' => $this->inputs['abn_registered_term'] < 2 ? 'ABN & GST < 24 months' : null,
            'Non Property Owner' => ! $this->isPropertyOwner() ? 'Non Property Owner' : null,
        ])
            ->filter()
            ->map(fn ($key) => $this->constants['referenceRateLoadings'][$key] ?? 0)
            ->sum();
    }

    public function getRates()
    {
        $rates = $this->getRatesResult();
        $this->getBrokerageLoadingTable();

        $earnRateKeys = array_keys($this->brokerageLoading);
        $lastKey = count($this->brokerageLoading) - 1;

        return [
            'actual' => $this->getActualRates($rates['Lender Rate'], $rates['Writing Rate']),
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
        $rates = $this->getRatesResult();
        $this->getBrokerageLoadingTable();

        switch ($type) {
            case 'actual':
                if (InputHelper::checkInputValue($this->inputs, 'requested_writing_rate')) {
                    return $rates['Actual Brokrage EX GST'] * 1.1;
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

    public function isPropertyOwner(): bool
    {
        return in_array($this->inputs['residential_status'], [
            'Own Outright',
            'Mortgage',
        ]) || $this->inputs['property_owner'] === 'Yes';
    }

    public function getRateRow(): string
    {
        $naf = $this->getNaf();

        return match (true) {
            $naf < 25001 => '$5,000 - $25,000',
            $naf < 50001 => '$25,001 - $50,000',
            $naf < 150001 => '$50,001 - $150,000',
            default => '> $150,000',
        };
    }

    public function getMaxLendProfile(): int
    {
        $tierResult = array_sum($this->tierCalc());

        return match ($tierResult) {
            1 => 300000,
            2 => 250000,
            3 => 50000,
            4 => 150000,
            5 => 75000,
            6 => 25000,
            default => 0,
        };
    }

    public function getMaxLendAssetType(): int
    {
        if ($this->isMotorVehicle()) {
            return 150000;
        }

        return match ($this->getAssetCategories()) {
            1 => 300000,
            2 => 150000,
            default => 100000,
        };
    }

    public function getMaxLend(): int
    {
        return min($this->getMaxLendProfile(), $this->getMaxLendAssetType());
    }

    public function getRow(): string
    {
        return match ($this->getAssetCategories()) {
            1 => 'Primary and Auto',
            2 => 'Secondary',
            3 => 'Tertiary',
            default => 'N/A',
        };
    }

    public function getRateAddOn(float $actual): float
    {
        return match (true) {
            $actual > 7 => 1.5,
            $actual > 6 => 1,
            $actual > 5 => 0.5,
            default => 0.0
        };
    }

    public function isMotorVehicle(): bool
    {
        return $this->inputs['asset_type'] === 'Motor Vehicle';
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

        $variables['max_brokerage'] = 8;

        $variables['requested'] = ((InputHelper::checkInputValue($this->inputs, 'brokerage_amount')) ? $this->inputs['brokerage_amount'] / $nafBeforeFees : 0) * 100;

        $variables['actual'] = min($variables['max_brokerage'], $variables['requested']);

        $variables['rate_addon'] = $this->getRateAddOn($variables['actual']);

        $variables['brokerage_gst'] = $variables['actual'] / 100 * $this->getNafBeforeFees();

        return $variables;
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
