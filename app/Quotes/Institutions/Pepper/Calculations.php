<?php

namespace App\Quotes\Institutions\Pepper;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use Illuminate\Support\Facades\DB;

class Calculations
{
    protected $inputs;

    protected $constants;

    protected $brokerageLoading;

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

    public function isSelfDec()
    {
        return ($this->inputs['business_income_verification_method'] == 'Full Documentation') ? 'No' : 'Yes';
    }

    public function getTotalActualLenderFee()
    {
        if ($this->inputs['vendor_type'] == 'Private Sale') {
            $fee = $this->constants['private_sale_fee'];
        } else {
            $fee = $this->constants['lender_establishment_fee'];
        }

        return $fee + $this->constants['ppsr'];
    }

    public function getActualBrokerFee()
    {
        return min($this->constants['maximum_broker_fee'], $this->inputs['requested_broker_fee']);
    }

    public function getMaxAgeEOT()
    {
        $assetCategory = $this->getAssetCategory();
        $tier = $this->getTier();

        if ($assetCategory == 'TERTIARY') {
            return 8;
        } elseif ($this->inputs['asset_type'] == 'Motor Vehicle' && $tier == 'A') {
            return 20;
        } elseif ($this->inputs['asset_type'] == 'Motor Vehicle' && $this->inputs['business_income_verification_method'] == 'Full Documentation') {
            return 20;
        } else {
            return 15;
        }
    }

    public function getRequestedAgeEOT()
    {
        $termYears = $this->inputs['term_requested'] / 12;

        return $this->constants['vehicle_age'] + $termYears;
    }

    public function getAdjustedAcceptableAgeTerm()
    {
        $termYears = $this->inputs['term_requested'] / 12;

        if ($this->getRequestedAgeEOT() <= $this->getMaxAgeEOT()) {
            return $this->inputs['term_requested'];
        } else {
            return ($termYears - ($this->getRequestedAgeEOT() - $this->getMaxAgeEOT())) * 12;
        }
    }

    public function getActualTerm()
    {
        return $this->getAdjustedAcceptableAgeTerm();
    }

    public function getRetailGlassesValue()
    {
        if ($this->inputs['vehicle_condition'] == 'New') {
            return $this->inputs['dealer_retail'];
        } else {
            return $this->inputs['retail_value'];
        }
    }

    public function getLTVOffRetail()
    {
        $retailGlassesValue = (float) $this->getRetailGlassesValue();

        return ($retailGlassesValue != 0) ? ($this->getNaf() / $retailGlassesValue) : 0;
    }

    public function getLTVApplicable()
    {
        return $this->getLTVOffRetail() * 100;
    }

    public function getMaxAllowableLTV()
    {
        switch ($this->getTier()) {
            case 'A':
                return 180;

            case 'B':
                return 150;

            case 'C':
                return 120;

            default:
                break;
        }
    }

    public function getResidualRow()
    {
        if ($this->inputs['asset_type'] == 'Motor Vehicle') {
            if ($this->constants['vehicle_age'] <= 1 || $this->inputs['vehicle_condition'] == 'New') {
                return '1 Year';
            } elseif ($this->constants['vehicle_age'] <= 3) {
                return '2 to 3 Years';
            } elseif ($this->constants['vehicle_age'] <= 5) {
                return '4 to 5 Years';
            }
        }

        if ($this->inputs['asset_type'] == 'Agricultural Machinery'
            || in_array($this->inputs['sub_asset_type'], [
                'Rigid Truck (> 4.5t)',
                'Trailer (truck)',
                'Bus',
                'Material Handling - Fork Lifts, Scissor Lifts, etc',
            ])
        ) {
            return 'Trailers, Rigid Trucks, Buses, Agri, Forklift';
        }

        if ($this->inputs['asset_type'] == 'Yellow Goods') {
            return 'Yellow Goods';
        }

        if ($this->inputs['sub_asset_type'] == 'Industrial Plant - Lathes, Presses, etc') {
            return 'Plant and Equipment';
        }

        return 'N/A';
    }

    public function getResidualAllowedPercentage()
    {
        $term = (int) $this->getActualTerm();

        if ($term > 60) {
            $term = '>60';
        }

        if ($this->productCanHaveBalloon() == 'Yes' && $this->getResidualRow() != 'N/A') {
            $table = ($this->inputs['asset_type'] == 'Motor Vehicle') ? 'pepper_allowable_residuals' : 'pepper_residual_guidelines_commercial_assets';
            $result = DB::connection('quotes')->table($table)
                ->where('age', (string) $this->getResidualRow())
                ->where('term', (string) $term)
                ->first();

            return ! empty($result) ? $result->residual : 0;
        }
    }

    public function productCanHaveBalloon()
    {
        if ($this->inputs['asset_type'] == 'Leisure Goods'
            || in_array($this->inputs['sub_asset_type'], [
                'Medical Equipment',
                'Office Equipment - Copiers, Printers, etc',
                'Computer Hardware',
                'POS Systems',
                'Solar Equipment',
                'Other - Not listed',
                'Crane',
            ])
        ) {
            return 'No';
        }

        return 'Yes';
    }

    public function getRequestedResidual()
    {
        return $this->inputs['balloon_requested'];
    }

    public function getMaxAllowableResidual()
    {
        return max($this->inputs['vehicle_purchase_price'], ($this->inputs['amount_required'] - $this->inputs['payout_amount'])) * $this->getResidualAllowedPercentage();
    }

    public function getResidualAmount()
    {
        return min($this->getMaxAllowableResidual(), $this->getRequestedResidual());
    }

    public function getNafBeforeFees()
    {
        return $this->inputs['amount_required'];
    }

    public function getNaf()
    {
        return $this->getNafBeforeFees() + $this->getActualBrokerFee() + $this->getTotalActualLenderFee();
    }

    public function getResidenceDetailed()
    {
        $residentialStatus = $this->inputs['residential_status'];

        if (in_array($residentialStatus, ['Mortgage', 'Own Outright']) || $this->inputs['property_owner'] == 'Yes') {
            return 'Mortgage';
        } elseif (strpos($residentialStatus, 'Renter') !== false) {
            return 'Renter';
        } else {
            return 'Boarder';
        }
    }

    public function getDepositPercentage()
    {
        return ($this->inputs['vehicle_purchase_price'] != 0) ? ($this->inputs['deposit'] / $this->inputs['vehicle_purchase_price']) : 0;
    }

    public function getCommercialAsset()
    {
        $abnTerm = $this->inputs['abn_registered_term'];
        $gstTerm = $this->inputs['gst_registered_term'];

        if ($abnTerm >= 3 && $gstTerm >= 2) {
            return 3;
        } elseif ($abnTerm >= 2 && $gstTerm >= 1) {
            return 2;
        } else {
            return 1;
        }
    }

    public function getResidential()
    {
        $residentialDetailed = $this->getResidenceDetailed();
        $depositPercentage = $this->getDepositPercentage() * 100;

        if ($residentialDetailed == 'Mortgage') {
            return 3;
        } elseif ($residentialDetailed == 'Renter' && $depositPercentage >= 20) {
            return 2;
        } else {
            return 1;
        }
    }

    public function getBeforeInfringements()
    {
        return min($this->getCommercialAsset(), $this->getResidential());
    }

    public function getInfringements()
    {
        if ($this->inputs['credit_history'] == 'No Infringements') {
            return 0;
        } elseif ($this->inputs['credit_history'] == 'Paid Infringements') {
            return 1;
        } else {
            return 2;
        }
    }

    public function getTier()
    {
        $tier = max(($this->getBeforeInfringements() - $this->getInfringements()), 1);

        switch ($tier) {
            case 1:
                return 'C';

            case 2:
                return 'B';

            case 3:
                return 'A';

            default:
                break;
        }
    }

    public function getAssetCategory()
    {
        $assetType = $this->inputs['asset_type'];
        $subAssetType = $this->inputs['sub_asset_type'];

        if ($assetType != 'Other Equipment' || $subAssetType == 'Material Handling - Fork Lifts, Scissor Lifts, etc') {
            return 'PRIME';
        } elseif ($subAssetType == 'Industrial Plant - Lathes, Presses, etc' || $subAssetType == 'Other - Not Listed') {
            return 'SECONDARY';
        } else {
            return 'TERTIARY';
        }
    }

    public function getRateChart()
    {
        $assetType = $this->inputs['asset_type'];
        $subAssetType = $this->inputs['sub_asset_type'];

        if (in_array($assetType, ['Motor Vehicle', 'Leisure Goods', 'Heavy Vehicles', 'Yellow Goods', 'Agricultural Machinery'])) {
            return 'A';
        } elseif ($assetType == 'Other Equipment') {
            return 'C';
        } else {
            return null;
        }
    }

    public function getRateColumn()
    {
        if ($this->getRateChart() == 'A') {
            if ($this->inputs['vehicle_condition'] == 'New') {
                return 'New';
            } elseif ($this->constants['vehicle_age'] < 4) {
                return 'Used 0-3 yrs';
            } else {
                return 'Used 4+ yrs';
            }
        }

        return ($this->inputs['vehicle_condition'] == 'New') ? 'New and Demo' : 'Used';
    }

    public function getMaxAllowableNAFDealer()
    {
        if ($this->isCaravan() != 0) {
            return 110000;
        } elseif ($this->isMotorbike() != 0 || $this->inputs['sub_asset_type'] == 'Trail Bike - Unregistered') {
            return $this->getTier() == 'C' ? 40000 : 55000;
        } elseif ($this->getTier() == 'B' && $this->isSelfDec() == 'No' && $this->getAssetCategory() == 'SECONDARY') {
            return 150000;
        } else {
            $allowableNaf = [
                'A' => [
                    'PRIME' => 250000,
                    'SECONDARY' => 150000,
                    'TERTIARY' => 75000,
                ],
                'B' => [
                    'PRIME' => 150000,
                    'SECONDARY' => 100000,
                    'TERTIARY' => 55000,
                ],
                'C' => [
                    'PRIME' => 40000,
                    'SECONDARY' => 0,
                    'TERTIARY' => 0,
                ],
            ];

            $asset = $this->getAssetCategory();
            $tier = $this->getTier();

            return data_get($allowableNaf, "{$tier}.{$asset}");
        }
    }

    public function getMaxAllowableNAFPrivateSale()
    {
        $asset = $this->getAssetCategory();

        switch ($asset) {
            case 'PRIME':
                return 150000;

            case 'SECONDARY':
                return 100000;

            case 'TERTIARY':
                return 0;

            default:
                return 0;
        }
    }

    public function getMaxAllowableNAF()
    {
        if ($this->inputs['vendor_type'] == 'Dealer') {
            return $this->getMaxAllowableNAFDealer();
        } elseif ($this->inputs['vendor_type'] == 'Private Sale') {
            return min($this->getMaxAllowableNAFDealer(), $this->getMaxAllowableNAFPrivateSale());
        }

        return 0;
    }

    public function getBaseRate()
    {
        $category = ($this->getRateChart() == 'A') ? 'Primary' : 'Secondary & Tertiary';
        $age = $this->getRateColumn();
        $tier = $this->getTier();

        $result = DB::connection('quotes')->table('pepper_base_rates')
            ->where('category', $category)
            ->where('age', $age)
            ->where('tier', $tier)
            ->first();

        return ! empty($result) ? ($result->rate + $this->getRateLoadings()) : 0;
    }

    public function isMotorbike()
    {
        return ($this->inputs['sub_asset_type'] == 'Motorbike - Road Registered') ? 2 : 0;
    }

    public function isCaravan()
    {
        return ($this->inputs['sub_asset_type'] == 'Caravan' || $this->inputs['sub_asset_type'] == 'Camper Trailer' || $this->inputs['sub_asset_type'] == 'Motorhome') ? 3 : 0;
    }

    public function isMarine()
    {
        return ($this->inputs['sub_asset_type'] == 'Boat - Trailered' || $this->inputs['sub_asset_type'] == 'Boat - Moared' || $this->inputs['sub_asset_type'] == 'Jetski') ? 4 : 0;
    }

    public function getTerm60Add50()
    {
        if ($this->isCaravan() > 0) {
            return 0;
        } elseif ($this->getActualTerm() > 60) {
            return 0.5;
        }

        return 0;
    }

    public function getPrivateSales()
    {
        if ($this->inputs['vendor_type'] == 'Private Sale') {
            return 0.5;
        }

        return 0;
    }

    public function getRateLoadings()
    {
        return $this->getTerm60Add50() + $this->getPrivateSales();
    }

    public function getPaymentTerms()
    {
        return CommonHelper::getPaymentTermsType($this->inputs['payment_terms']);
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
                'base-rate' => (float) $this->getBaseRate(),
                'customer-rate' => (float) ($requestedWritingRate) ? $this->getActualWritingRate() : $percentageB['customer_rate'],
            ],
            'base' => [
                'base-rate' => (float) $this->getBaseRate(),
                'customer-rate' => (float) $this->getBaseRate(),
            ],
            'max' => [
                'base-rate' => (float) $this->getBaseRate(),
                'customer-rate' => (float) $this->brokerageLoading[$earnRateKeys[$lastKey]]['max_rate_to_customer'],
            ],
        ];
    }

    public function getMonthlyPayment($rate, $type)
    {
        $nper = $this->getActualTerm();
        $pv = $this->getNaf();
        $fv = $this->getCommisionIncGST($rate, $type);
        $percentageB = $this->getAsPercentageB();
        $residualAmount = $this->getResidualAmount();

        switch ($type) {
            case 'actual':
                if (InputHelper::checkInputValue($this->inputs, 'requested_writing_rate')) {
                    $d = $fv * (6.819 / 100);
                    $m = $d + (-$pv - $fv);

                    return round((CommonHelper::pmt($rate / 12, $nper, -$m, $residualAmount, $this->getPaymentTerms()) + $this->constants['monthly_account_fee']), 2);
                }

                return $percentageB['payment'] + $this->constants['monthly_account_fee'];

            case 'base':
                return round((CommonHelper::pmt($rate / 12, $nper, $pv, $residualAmount, $this->getPaymentTerms()) + $this->constants['monthly_account_fee']), 2);

            case 'max':
                $earnRateKeys = array_keys($this->brokerageLoading);
                $lastKey = count($this->brokerageLoading) - 1;

                return $this->brokerageLoading[$earnRateKeys[$lastKey]]['max_earn_payment'] + $this->constants['monthly_account_fee'];

            default:
                break;
        }
    }

    public function getCommisionIncGST($rates, $type)
    {
        $percentageA = $this->getAsPercentageA();

        switch ($type) {
            case 'actual':
                if (InputHelper::checkInputValue($this->inputs, 'requested_writing_rate')) {
                    return $this->getActualBrokerageExGst() * 1.1;
                }

                return $percentageA['brokerage_gst'] * 1.1;

            case 'base':
                return 0;

            case 'max':
                $earnRateKeys = array_keys($this->brokerageLoading);
                $lastKey = count($this->brokerageLoading) - 1;

                return $this->brokerageLoading[$earnRateKeys[$lastKey]]['max_earn_net_gst'] * 1.1;

            default:
                $hidden = 0;

                break;
        }
    }

    public function getMaxAllowableNAFFullDoc()
    {
        if ($this->isSelfDec() == 'No'
            && in_array($this->getTier(), ['B', 'A'])
        ) {
            return 300000;
        }

        return 80000;
    }

    public function getLenderRateTable($key)
    {
        $rates = [
            '4.50' => 0.50,
            '5.00' => 0.50,
            '5.50' => 1.00,
            '6.00' => 1.00,
            '6.50' => 1.50,
            '7.00' => 1.50,
            '7.50' => 2.00,
            '8.00' => 2.00,
        ];

        return (isset($rates[$key])) ? $rates[$key] : 0;
    }

    public function getBrokerageLoadingTable()
    {
        $baseRate = $this->getBaseRate();
        $nafBeforeFees = $this->getNafBeforeFees();
        $termYears = $this->inputs['term_requested'] / 12;
        $naf = $this->getNaf();
        $earnRateList = [];
        $paymentTerms = $this->getPaymentTerms();
        $actualTerm = $this->getActualTerm();
        $residualAmount = $this->getResidualAmount();

        foreach ($this->brokerageLoading as $key => $value) {
            $earnRate = (float) $key;

            $this->brokerageLoading[$key]['max_earn_net_gst'] = ($naf * $earnRate / 100);

            if ($key !== '0.00') {
                $maxEarnGst = $this->brokerageLoading[$key]['max_earn_net_gst'] * 1.1;
                $this->brokerageLoading[$key]['max_earn_naf'] = ($naf + $maxEarnGst) - ($maxEarnGst * (6.819 / 100));
            } else {
                $this->brokerageLoading[$key]['max_earn_naf'] = $naf + ($this->brokerageLoading[$key]['max_earn_net_gst'] * 1.1);
            }

            $this->brokerageLoading[$key]['lender_rate'] = $baseRate;
            $this->brokerageLoading[$key]['max_earn_payment'] = CommonHelper::pmt($baseRate / 12, $actualTerm, $this->brokerageLoading[$key]['max_earn_naf'], $residualAmount, $paymentTerms);
            $this->brokerageLoading[$key]['max_rate_to_customer'] = round(CommonHelper::rate($actualTerm, $this->brokerageLoading[$key]['max_earn_payment'], $naf, $residualAmount, $paymentTerms) * 12, 2);

            $earnRateList['Base Rate'] = round($this->brokerageLoading[$key]['max_rate_to_customer'], 4);
        }

        return $earnRateList;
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

    public function getActualBrokerageExGst()
    {
        return $this->getBrokerageLoading('max_earn_net_gst');
    }

    public function getBrokerageLoading($columnName)
    {
        $this->getBrokerageLoadingTable();
        $writingRate = $this->getActualWritingRate();
        $key = array_search($writingRate, array_column($this->brokerageLoading, 'max_rate_to_customer'));
        $earnRates = array_keys($this->brokerageLoading);

        return $this->brokerageLoading[$earnRates[$key]][$columnName];
    }

    private function getRequestedRate()
    {
        return $this->inputs['requested_writing_rate'];
    }

    private function getAsPercentageA()
    {
        $variables = [];
        $naf = $this->getNaf();
        $brokerageAmount = $this->inputs['brokerage_amount'] ?? 0;

        $variables['max_brokerage'] = 8;

        $variables['requested'] = $brokerageAmount / $naf;

        $variables['actual'] = min($variables['max_brokerage'], $variables['requested']);

        $variables['brokerage_gst'] = $variables['actual'] * $naf;

        return $variables;
    }

    private function getAsPercentageB()
    {
        $variables = [];
        $percentage = $this->getAsPercentageA();
        $baseRate = $this->getBaseRate();
        $actualTerm = $this->getActualTerm();
        $naf = $this->getNaf();
        $residualAmount = $this->getResidualAmount();
        $paymentTerms = $this->getPaymentTerms();
        $calculatedPercentage = $percentage['brokerage_gst'] * 1.1;

        $variables['lender_rate'] = $baseRate;

        $variables['naf_inc_brokerage'] = ($naf + $calculatedPercentage) - ($calculatedPercentage * (6.819 / 100));

        $variables['payment'] = CommonHelper::pmt($variables['lender_rate'] / 12, $actualTerm, $variables['naf_inc_brokerage'], $residualAmount, $paymentTerms);

        $variables['customer_rate'] = CommonHelper::rate($actualTerm, $variables['payment'], $naf, $residualAmount, $paymentTerms) * 12;

        return $variables;
    }
}
