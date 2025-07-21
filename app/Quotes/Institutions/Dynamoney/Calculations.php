<?php

namespace App\Quotes\Institutions\Dynamoney;

use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeOtherEquipment;
use App\Nodifi\Enum\Values\SaleType;
use App\Quotes\Data\Input;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Models\Rates\DynamoneyBaseRate;
use Illuminate\Support\Facades\DB;

class Calculations implements Definitions
{
    /** @var array<string, int> */
    protected array $rateChartSelection = [
        'Tier 1' => 5,
        'Tier 2' => 1,
        'Tier 3' => 2,
        'Tier 4' => 3,
    ];

    protected array $brokerageLoading = [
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

    public function __construct(protected Input $input) {}

    public function getTotalActualFees()
    {
        if ($this->input['vendor_type'] == 'Private Sale'
            || $this->input['vendor_type'] == 'Sale & Buyback'
            || $this->input['vendor_type'] == 'Refinance') {
            return static::PRIVATE_SALE_LEASE_BACK_CHATTEL_MORTGAGE_FEE + static::PPSR;
        }

        return static::CHATTEL_MORTGAGE_LENDER_FEE + static::PPSR;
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
        } elseif (in_array($this->input['sub_asset_type'], ['Rigid Truck (> 4.5t)', 'Prime Mover', 'Trailer (truck)'])) {
            return 25;
        } elseif (in_array($this->input['sub_asset_type'], ['Crane', 'Material Handling - Fork Lifts, Scissor Lifts, etc', 'Bus'])
            || in_array($this->input['asset_type'], ['Yellow Goods', 'Agricultural Machinery'])) {
            return 20;
        } elseif (in_array($this->input['sub_asset_type'], ['Caravan', 'Camper Trailer', 'Industrial Plant - Lathes, Presses, etc', 'Medical Equipment'])) {
            return 15;
        } elseif ($this->input['sub_asset_type'] == 'Solar Equipment') {
            return 7;
        } elseif ($rateChart == 3 || $rateChart == 4) {
            return 5;
        }

        return 0;
    }

    public function getCurrentAssetAge()
    {
        return $this->input->securityAge();
    }

    public function getRequestedAgeEOT()
    {
        $termYears = $this->input['term_requested'] / 12;

        return $this->input->securityAge() + $termYears;
    }

    public function getAdjustedAcceptableTerm()
    {
        $requestedAgeAtEot = $this->getRequestedAgeEOT();
        $maxAgeAtEndOfTerm = $this->getMaxAgeAtEndOfTerm();
        $termYears = $this->input['term_requested'] / 12;

        if ($requestedAgeAtEot <= $maxAgeAtEndOfTerm) {
            return $this->input['term_requested'];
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
        return static::PAYMENT_TERMS;
    }

    public function getMinimumBrokerFee()
    {
        return static::MINIMUM_BROKER_FEE;
    }

    public function getMaximumBrokerFee()
    {
        return static::MAXIMUM_BROKER_FEE;
    }

    public function getRequestedBrokerFee()
    {
        return $this->input['requested_broker_fee'];
    }

    public function getDepositPercentage()
    {
        if ($this->input['vehicle_purchase_price'] == 0) {
            return -1;
        } else {
            return ($this->input['deposit'] + $this->input['trade_in_amount'] - $this->input['payout_amount']) / $this->input['vehicle_purchase_price'];
        }
    }

    public function getMaxNafFullDoc()
    {
        $rateChartNumber = $this->getRateChartSelection();

        if ($rateChartNumber == 1) {
            return ($this->input->isPropertyOwner()) ? 1000000 : 250000;
        } elseif (in_array($rateChartNumber, [2, 3, 4])) {
            return ($this->input->isPropertyOwner()) ? 500000 : 250000;
        } else {
            return ($this->input->isPropertyOwner()) ? 1000000 : 250000;
        }
    }

    public function getActualBrokerFee()
    {
        return min($this->getMaximumBrokerFee(), $this->getRequestedBrokerFee());
    }

    public function getRequestedResidual()
    {
        return $this->input['balloon_requested'];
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
        return $this->input['amount_required'];
    }

    public function getNaf()
    {
        return $this->getTotalActualFees() + $this->getActualBrokerFee() + $this->getNafBeforeFees();
    }

    public function getRetailValue()
    {
        return ($this->input['vehicle_condition'] == 'New') ? $this->input['dealer_retail'] : $this->input['retail_value'];
    }

    public function getLtvOffRetail()
    {
        $retail = $this->getRetailValue();
        $naf = $this->getNaf();

        return ($retail < 1000) ? 0 : $naf / $retail;
    }

    public function getMaxAllowableLtv()
    {
        return ($this->input['vendor_type'] == 'Dealer') ? 125 : 100;
    }

    public function getRateChartSelection()
    {
        $selections = [
            'Tier 2' => (in_array($this->input['asset_type'], [
                'Heavy Vehicles',
                'Yellow Goods',
                'Agricultural Machinery',
            ]) || in_array($this->input['sub_asset_type'], [
                'Material Handling - Fork Lifts, Scissor Lifts, etc',
                'Caravan',
                'Camper Trailer',
            ])) ? $this->rateChartSelection['Tier 2'] : 0,

            'Tier 3' => in_array($this->input['sub_asset_type'], [
                'Industrial Plant - Lathes, Presses, etc',
                'Solar Equipment',
                'Medical Equipment',
            ]) ? $this->rateChartSelection['Tier 3'] : 0,

            'Tier 4' => in_array($this->input['sub_asset_type'], [
                'Office Equipment - Copiers, Printers, etc',
                'Computer Hardware',
                'Other - Not listed',
            ]) ? $this->rateChartSelection['Tier 4'] : 0,

            'Tier 1' => $this->input['asset_type'] === 'Motor Vehicle' ? $this->rateChartSelection['Tier 1'] : 0,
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
        $rateColumn = $this->input['vehicle_condition'];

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

    public function getBaseRate(): float
    {
        [$category, $term, $type] = $this->getRateRowLookup();

        if ($this->qualifiesForPromoRate()) {
            $rate = self::PROMO_RATE;
        } else {
            $rate = DynamoneyBaseRate::where([
                'category' => $category,
                'type' => $type,
                'term' => $term,
            ])->value('rate') ?: 0.0;
        }

        return $rate > 0 ? $rate + $this->getRateLoadings() : $rate;
    }

    public function getLenderRate()
    {
        return $this->getBrokerageLoading('lender_rate');
    }

    public function getRequestedRate()
    {
        return $this->input['requested_writing_rate'];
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

    public function getBrokerageLoading(string $columnName): float
    {
        $this->getBrokerageLoadingTable();
        $writingRate = $this->getWritingRate();

        $selectedLoading = collect($this->brokerageLoading)
            ->first(fn (array $row) => $row['max_rate_to_customer'] === $writingRate);

        return ($columnName === 'lender_rate' && is_null($selectedLoading))
            ? round(collect($this->brokerageLoading)->first()['max_rate_to_customer'], 2)
            : $selectedLoading[$columnName] ?? 0.0;
    }

    public function getBrokerageLoadingTable()
    {
        $baseRate = $this->getBaseRate();
        $nafBeforeFees = $this->getNafBeforeFees();
        $actualTerm = $this->getActualTerm();
        $paymentTerms = $this->getPaymentTerms();
        $actualResidualAmount = $this->getActualResidualAmount();
        $naf = $this->getNaf();
        $earnRateList = [];
        $pv = -$naf + $this->brokerTrailFee();

        foreach (array_keys($this->brokerageLoading) as $key) {
            $earnRate = (float) $key;

            $this->brokerageLoading[$key] = [
                'max_earn_net_gst' => $maxEarnNetGst = ($nafBeforeFees * $earnRate) / 100,
                'lender_rate' => $lenderRate = $this->getLenderRateTable($key) + $baseRate,
                'max_earn_naf' => $maxEarnNaf = $naf + $maxEarnNetGst - $this->brokerTrailFee(),
                'max_earn_payment' => $maxEarnPayment = CommonHelper::pmt($lenderRate / 12, $actualTerm, $maxEarnNaf, $actualResidualAmount, $paymentTerms),
                'max_rate_to_customer' => CommonHelper::rate($actualTerm, $maxEarnPayment, -$pv, $actualResidualAmount, $paymentTerms) * 12,
            ];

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
        return array_sum($this->getRateLoadingsTable());
    }

    /**
     * @return array<string, float>
     */
    public function getRateLoadingsTable(): array
    {
        $creditScore = $this->input->creditScoreRange;

        return [
            'Director Score < 500' => ($creditScore > 0 && $creditScore < 500)
                ? static::RATE_LOADINGS['Director Score < 500']
                : 0.0,
            'Private Sale' => in_array($this->input->vendorType, [SaleType::privateSale(), SaleType::refinance(), SaleType::saleBuyback()])
                ? static::RATE_LOADINGS['Private Sale']
                : 0.0,
            'Yellow Goods' => $this->input->assetType === AssetType::YellowGoods->value
                ? static::RATE_LOADINGS['Yellow Goods']
                : 0.0,
            'Non-property owner' => $this->input->isPropertyOwner() === false
                ? static::RATE_LOADINGS['Non-property owner']
                : 0.0,
            'ABN/GST age < 24 months' => ($this->input['abn_registered_term'] < 2 || $this->input['gst_registered_term'] < 2)
                ? static::RATE_LOADINGS['ABN/GST age < 24 months']
                : 0.0,
            'Paid adverse' => ($this->input['credit_history'] != 'No Infringements')
                ? static::RATE_LOADINGS['Paid adverse']
                : 0.0,
            'Tier 1 and 2 Age Loadings' => $this->tierOneAndTwoLoading(),
        ];
    }

    public function getRates()
    {
        $this->getBrokerageLoadingTable();

        $earnRateKeys = array_keys($this->brokerageLoading);
        $lastKey = count($this->brokerageLoading) - 1;
        $percentageB = $this->getAsPercentageB();

        return [
            'actual' => [
                'base-rate' => (float) empty($this->input->brokerageAmount) ? $this->getLenderRate() : $percentageB['lender_rate'],
                'customer-rate' => (float) empty($this->input->brokerageAmount) ? $this->getWritingRate() : $percentageB['customer_rate'],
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
                return (InputHelper::checkInputValue($this->input, 'requested_writing_rate')) ? $this->getActualBrokerageExGst() * 1.1 : $percentageA['brokerage'] * 1.1;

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
        if ($this->input->requestedWritingRate === 0.0) {
            $percentageB = $this->getAsPercentageB();

            if ($type == 'actual') {
                return $percentageB['payment'];
            }
        }

        $nper = $this->getActualTerm();
        $paymentTerms = $this->getPaymentTerms();
        $fv = empty($this->getActualResidualAmount()) ? 0 : $this->getActualResidualAmount();
        $pv = -$this->getNaf() - $this->brokerTrailFee();

        return CommonHelper::pmt($rate / 12, $nper, -$pv, $fv, $paymentTerms) + static::MONTHLY_ACCOUNT_FEE;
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
        return $this->input->securityAge() + ($this->getActualTerm() / 12);
    }

    public function qualifiesForPromoRate(): bool
    {
        return $this->qualifyAbnGstOverFiveYears() && $this->qualifyTiersAssets() && $this->qualifyNoYellowGoodsNorMaterialHandlingForkLifts();
    }

    private function brokerTrailFee(): float
    {
        return $this->getActualBrokerFee() / 11;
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
        $nafBeforeFees = $this->input['amount_required'];

        return [
            'max_brokerage' => $maxBrokerage = 0.08,
            'requested' => $requested = (InputHelper::checkInputValue($this->input, 'brokerage_amount'))
                ? $this->input['brokerage_amount'] / $nafBeforeFees
                : 0,
            'actual' => $actual = min($maxBrokerage, $requested),
            'rate_addon' => $this->getRateAddOn($actual * 100),
            'brokerage' => ($actual * $nafBeforeFees),
        ];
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

    private function qualifyAbnGstOverFiveYears(): bool
    {
        return $this->input->gstRegisteredTerm >= 5;
    }

    private function qualifyTiersAssets(): bool
    {
        return in_array($this->getRateChartSelection(), [5, 1]);
    }

    private function qualifyNoYellowGoodsNorMaterialHandlingForkLifts(): bool
    {
        return $this->input->assetType !== AssetType::YellowGoods->value
            || $this->input->subAssetType !== AssetTypeOtherEquipment::MaterialHandlingForkLiftsEtc->value;
    }

    private function getAsPercentageB()
    {
        $baseRate = $this->getBaseRate();
        $percentage = $this->getAsPercentageA();
        $actualTerm = $this->getActualTerm();
        $residualAmount = $this->getActualResidualAmount();
        $paymentTerms = $this->getPaymentTerms();
        $naf = $this->getNaf();
        $pv = -$naf + $this->brokerTrailFee();

        return [
            'lender_rate' => $lenderRate = $baseRate + $percentage['rate_addon'],
            'naf_inc_brokerage' => $nafIncBrokerage = ($naf + $percentage['brokerage'] - $this->brokerTrailFee()),
            'payment' => $payment = CommonHelper::pmt($lenderRate / 12, $actualTerm, $nafIncBrokerage, $residualAmount, $paymentTerms) + static::MONTHLY_ACCOUNT_FEE,
            'customer_rate' => CommonHelper::rate($actualTerm, $payment, -$pv, $residualAmount, $paymentTerms) * 12,
        ];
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
