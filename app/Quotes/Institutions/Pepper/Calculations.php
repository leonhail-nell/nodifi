<?php

namespace App\Quotes\Institutions\Pepper;

use App\Quotes\Data\Input;
use App\Quotes\Enums\Pepper\AssetCategory;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Models\Rates\PepperBaseRate;
use Illuminate\Support\Facades\DB;

class Calculations implements Definitions
{
    /** @var array<string, array> */
    protected array $brokerageLoading;

    public function __construct(protected Input $input)
    {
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
        return ($this->input['business_income_verification_method'] == 'Full Documentation') ? 'No' : 'Yes';
    }

    public function getTotalActualLenderFee()
    {
        if ($this->input['vendor_type'] == 'Private Sale') {
            $fee = static::PRIVATE_SALE_FEE;
        } else {
            $fee = static::LENDER_ESTABLISHMENT_FEE;
        }

        return $fee + static::PPSR;
    }

    public function getActualBrokerFee()
    {
        return min(static::MAXIMUM_BROKER_FEE, $this->input['requested_broker_fee']);
    }

    public function getMaxAgeEOT()
    {
        $tier = $this->getTier();

        if ($this->getAssetCategory() === AssetCategory::Tertiary) {
            return 8;
        } elseif ($this->input['asset_type'] == 'Motor Vehicle' && $tier == 'A') {
            return 20;
        } elseif ($this->input['asset_type'] == 'Motor Vehicle' && $this->input['business_income_verification_method'] == 'Full Documentation') {
            return 20;
        } else {
            return 15;
        }
    }

    public function getRequestedAgeEOT()
    {
        $termYears = $this->input['term_requested'] / 12;

        return $this->input->securityAge() + $termYears;
    }

    public function getAdjustedAcceptableAgeTerm()
    {
        $termYears = $this->input['term_requested'] / 12;

        if ($this->getRequestedAgeEOT() <= $this->getMaxAgeEOT()) {
            return $this->input['term_requested'];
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
        if ($this->input['vehicle_condition'] == 'New') {
            return $this->input['dealer_retail'];
        } else {
            return $this->input['retail_value'];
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
        $age = $this->input->securityAge();

        if ($this->input['asset_type'] == 'Motor Vehicle') {
            if ($age <= 1 || $this->input['vehicle_condition'] == 'New') {
                return '1 Year';
            } elseif ($age <= 3) {
                return '2 to 3 Years';
            } elseif ($age <= 5) {
                return '4 to 5 Years';
            }
        }

        if ($this->input['asset_type'] == 'Agricultural Machinery'
            || in_array($this->input['sub_asset_type'], [
                'Rigid Truck (> 4.5t)',
                'Trailer (truck)',
                'Bus',
                'Material Handling - Fork Lifts, Scissor Lifts, etc',
            ])
        ) {
            return 'Trailers, Rigid Trucks, Buses, Agri, Forklift';
        }

        if ($this->input['asset_type'] == 'Yellow Goods') {
            return 'Yellow Goods';
        }

        if ($this->input['sub_asset_type'] == 'Industrial Plant - Lathes, Presses, etc') {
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
            $table = ($this->input['asset_type'] == 'Motor Vehicle') ? 'pepper_allowable_residuals' : 'pepper_residual_guidelines_commercial_assets';

            return DB::connection('quotes')->table($table)
                ->where('age', (string) $this->getResidualRow())
                ->where('term', (string) $term)
                ->value('residual') ?: 0;
        }
    }

    public function productCanHaveBalloon()
    {
        if ($this->input['asset_type'] == 'Leisure Goods'
            || in_array($this->input['sub_asset_type'], [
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
        return $this->input['balloon_requested'];
    }

    public function getMaxAllowableResidual()
    {
        return max($this->input['vehicle_purchase_price'], ($this->input['amount_required'] - $this->input['payout_amount'])) * $this->getResidualAllowedPercentage();
    }

    public function getResidualAmount()
    {
        return min($this->getMaxAllowableResidual(), $this->getRequestedResidual());
    }

    public function getNafBeforeFees()
    {
        return $this->input['amount_required'];
    }

    public function getNaf()
    {
        return $this->getNafBeforeFees() + $this->getActualBrokerFee() + $this->getTotalActualLenderFee();
    }

    public function getResidenceDetailed()
    {
        $residentialStatus = $this->input['residential_status'];

        if ($this->input->isPropertyOwner()) {
            return 'Mortgage';
        } elseif (strpos($residentialStatus, 'Renter') !== false) {
            return 'Renter';
        } else {
            return 'Boarder';
        }
    }

    public function getDepositPercentage()
    {
        return ($this->input['vehicle_purchase_price'] != 0) ? ($this->input['deposit'] / $this->input['vehicle_purchase_price']) : 0;
    }

    public function getCommercialAsset()
    {
        $abnTerm = $this->input['abn_registered_term'];
        $gstTerm = $this->input['gst_registered_term'];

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
        if ($this->input['credit_history'] == 'No Infringements') {
            return 0;
        } elseif ($this->input['credit_history'] == 'Paid Infringements') {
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

    public function getAssetCategory(): AssetCategory
    {
        $assetType = $this->input['asset_type'];
        $subAssetType = $this->input['sub_asset_type'];

        return match (true) {
            $assetType !== 'Other Equipment' || $subAssetType === 'Material Handling - Fork Lifts, Scissor Lifts, etc' => AssetCategory::Prime,
            $subAssetType === 'Industrial Plant - Lathes, Presses, etc' => AssetCategory::Secondary,
            default => AssetCategory::Tertiary
        };
    }

    public function getRateChart(): string
    {
        return $this->getAssetCategory()->toRateChart();
    }

    public function getRateColumn()
    {
        if ($this->getRateChart() == 'A') {
            if ($this->input['vehicle_condition'] == 'New') {
                return 'New';
            } elseif ($this->input->securityAge() < 4) {
                return 'Used 0-3 yrs';
            } else {
                return 'Used 4+ yrs';
            }
        }

        return ($this->input['vehicle_condition'] == 'New') ? 'New and Demo' : 'Used';
    }

    public function getMaxAllowableNAFDealer()
    {
        if ($this->isCaravan() != 0) {
            return 110000;
        } elseif ($this->isMotorbike() != 0 || $this->input['sub_asset_type'] == 'Trail Bike - Unregistered') {
            return $this->getTier() == 'C' ? 40000 : 55000;
        } elseif ($this->getTier() == 'B' && $this->isSelfDec() == 'No' && $this->getAssetCategory() === AssetCategory::Secondary) {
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

            $asset = $this->getAssetCategory()->value;
            $tier = $this->getTier();

            return data_get($allowableNaf, "{$tier}.{$asset}");
        }
    }

    public function getMaxAllowableNAFPrivateSale()
    {
        switch ($this->getAssetCategory()) {
            case AssetCategory::Prime:
                return 150000;

            case AssetCategory::Secondary:
                return 100000;

            case AssetCategory::Tertiary:
                return 0;

            default:
                return 0;
        }
    }

    public function getMaxAllowableNAF()
    {
        if ($this->input['vendor_type'] == 'Dealer') {
            return $this->getMaxAllowableNAFDealer();
        } elseif ($this->input['vendor_type'] == 'Private Sale') {
            return min($this->getMaxAllowableNAFDealer(), $this->getMaxAllowableNAFPrivateSale());
        }

        return 0;
    }

    public function getBaseRate(): float
    {
        $rate = PepperBaseRate::where([
            'category' => $this->getAssetCategory()->value,
            'age' => $this->getRateColumn(),
            'tier' => $this->getTier(),
        ])->value('rate') ?: 0.0;

        return $rate > 0 ? $rate + $this->getRateLoadings() : 0.0;
    }

    public function isMotorbike()
    {
        return ($this->input['sub_asset_type'] == 'Motorbike - Road Registered') ? 2 : 0;
    }

    public function isCaravan()
    {
        return ($this->input['sub_asset_type'] == 'Caravan' || $this->input['sub_asset_type'] == 'Camper Trailer' || $this->input['sub_asset_type'] == 'Motorhome') ? 3 : 0;
    }

    public function isMarine()
    {
        return ($this->input['sub_asset_type'] == 'Boat - Trailered' || $this->input['sub_asset_type'] == 'Boat - Moared' || $this->input['sub_asset_type'] == 'Jetski') ? 4 : 0;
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
        if ($this->input['vendor_type'] == 'Private Sale') {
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
        return CommonHelper::getPaymentTermsType($this->input['payment_terms']);
    }

    public function getRates()
    {
        $this->getBrokerageLoadingTable();
        $earnRateKeys = array_keys($this->brokerageLoading);
        $lastKey = count($this->brokerageLoading) - 1;
        $requestedWritingRate = InputHelper::checkInputValue($this->input, 'requested_writing_rate');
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
                if (InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
                    $d = $fv * (6.819 / 100);
                    $m = $d + (-$pv - $fv);

                    return round((CommonHelper::pmt($rate / 12, $nper, -$m, $residualAmount, $this->getPaymentTerms()) + static::MONTHLY_ACCOUNT_FEE), 2);
                }

                return $percentageB['payment'] + static::MONTHLY_ACCOUNT_FEE;

            case 'base':
                return round((CommonHelper::pmt($rate / 12, $nper, $pv, $residualAmount, $this->getPaymentTerms()) + static::MONTHLY_ACCOUNT_FEE), 2);

            case 'max':
                $earnRateKeys = array_keys($this->brokerageLoading);
                $lastKey = count($this->brokerageLoading) - 1;

                return $this->brokerageLoading[$earnRateKeys[$lastKey]]['max_earn_payment'] + static::MONTHLY_ACCOUNT_FEE;

            default:
                break;
        }
    }

    public function getCommisionIncGST($rates, $type)
    {
        $percentageA = $this->getAsPercentageA();

        switch ($type) {
            case 'actual':
                if (InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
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
        $termYears = $this->input['term_requested'] / 12;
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
        return $this->input['requested_writing_rate'];
    }

    private function getAsPercentageA()
    {
        $variables = [];
        $naf = $this->getNaf();
        $brokerageAmount = $this->input['brokerage_amount'] ?? 0;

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
