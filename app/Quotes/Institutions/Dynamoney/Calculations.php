<?php

namespace App\Quotes\Institutions\Dynamoney;

use App\Enums\LoanTerm;
use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeHeavyVehicle;
use App\Enums\Quote\AssetTypeLeisure;
use App\Enums\Quote\AssetTypeOtherEquipment;
use App\Nodifi\Enum\Values\SaleType;
use App\Quotes\Data\Input;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\Dynamoney\Enums\Category;
use App\Quotes\Institutions\Dynamoney\Enums\VehicleAge;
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

    public function getMaxTerm(): LoanTerm
    {
        $currentAssetAge = $this->getCurrentAssetAge();

        if (! $this->getRateChartSelection()?->isTierOneOrTierTwo()) {
            return LoanTerm::TERM_60_MONTHS;
        }

        return match (true) {
            $currentAssetAge <= 8 => LoanTerm::TERM_84_MONTHS,
            $currentAssetAge === 9 => LoanTerm::TERM_72_MONTHS,
            default => LoanTerm::TERM_60_MONTHS,
        };
    }

    public function getMaxAgeAtEndOfTerm(): int
    {
        $rateChart = $this->getRateChartSelection();

        return match (true) {
            $rateChart?->isTierOne(),
            $this->isIndustrialSubAsset() => self::MAXIMUM_AGE_TERM_MOTOR_VEHICLE_INDUSTRIAL_SUB_ASSETS,
            $this->isHeavyVehicle() => self::MAXIMUM_AGE_TERM_HEAVY_VEHICLE,
            $this->isIndustrialAsset() => self::MAXIMUM_AGE_TERM_INDUSTRIAL_ASSETS,
            $this->input->subAssetType === AssetTypeOtherEquipment::SolarEquipment->value => self::MAXIMUM_AGE_TERM_SOLAR_EQUIPMENT,
            $rateChart?->isTierThreeOrTierFour() => self::MAXIMUM_AGE_TERM_SPECIALISED_OTHER_EQUIPMENTS,
            default => 0,
        };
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
        return min($this->getMaxTerm()->value, $this->getAdjustedAcceptableTerm());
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

    public function getMaxNafFullDoc(): float
    {
        return match (true) {
            $this->getRateChartSelection()?->isTierThreeOrTierFour() => $this->input->isPropertyOwner()
                ? self::NAF_TIER_3_AND_4_PROPERTY_OWNER
                : self::NAF_NON_PROPERTY_OWNER,
            default => $this->input->isPropertyOwner()
                ? self::NAF_TIER_1_AND_TIER_2_PROPERTY_OWNER
                : self::NAF_NON_PROPERTY_OWNER,
        };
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

    public function getRateChartSelection(): ?Category
    {
        return match (true) {
            $this->isMotorVehicle() => Category::TierOne,
            $this->isHeavyOrCertainLeisure() => Category::TierTwo,
            $this->isIndustrialOrSpecialised() => Category::TierThree,
            $this->isOfficeOrMiscellaneous() => Category::TierFour,
            default => null,
        };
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

    public function getBaseRate(): float
    {
        $category = $this->getRateChartSelection();
        $term = $category?->isTierOneOrTierTwo()
            ? VehicleAge::fromAssetAge($this->getCurrentAssetAge())
            : VehicleAge::fromVehicleCondition($this->input->vehicleCondition);

        $rate = DynamoneyBaseRate::where([
            'category' => $category,
            'term' => $term,
        ])->value('rate') ?: 0.0;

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
                ? static::RATE_LOADINGS_DIRECTOR_SCORE
                : 0.0,
            'Private Sale' => in_array($this->input->vendorType, [SaleType::privateSale(), SaleType::refinance(), SaleType::saleBuyback()])
                ? static::RATE_LOADINGS_PRIVATE_SALE
                : 0.0,
            'Non-property owner' => $this->input->isPropertyOwner() === false
                ? static::RATE_LOADINGS_NON_PROPERTY
                : 0.0,
            'ABN/GST age < 24 months' => ($this->input['abn_registered_term'] < 2 || $this->input['gst_registered_term'] < 2)
                ? static::RATE_LOADINGS_ABN_GST_AGE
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
            ->where('row', $this->getRateChartSelection()?->value)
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

    private function isHeavyVehicle(): bool
    {
        return in_array($this->input->subAssetType, [
            AssetTypeHeavyVehicle::RigidTruck45t->value,
            AssetTypeHeavyVehicle::PrimeMover->value,
            AssetTypeHeavyVehicle::TrailerTruck->value,
        ]);
    }

    private function isIndustrialAsset(): bool
    {
        return in_array($this->input->subAssetType, [
            AssetTypeHeavyVehicle::Crane->value,
            AssetTypeHeavyVehicle::Bus->value,
            AssetTypeOtherEquipment::MaterialHandlingForkLiftsEtc->value,
        ]) || in_array($this->input->assetType, [
            AssetType::YellowGoods->value,
            AssetType::AgriculturalMachinery->value,
        ]);
    }

    private function isIndustrialSubAsset(): bool
    {
        return in_array($this->input->subAssetType, [
            AssetTypeLeisure::Caravan->value,
            AssetTypeLeisure::CamperTrailer->value,
            AssetTypeOtherEquipment::IndustrialPlantLathesEtc->value,
            AssetTypeOtherEquipment::MedicalEquipment->value,
        ]);
    }

    private function isMotorVehicle(): bool
    {
        return $this->input->assetType === AssetType::MotorVehicle->value;
    }

    private function isHeavyOrCertainLeisure(): bool
    {
        return in_array($this->input->assetType, [
            AssetType::HeavyVehicles->value,
            AssetType::YellowGoods->value,
            AssetType::AgriculturalMachinery->value,
        ]) || in_array($this->input->subAssetType, [
            AssetTypeOtherEquipment::MaterialHandlingForkLiftsEtc->value,
            AssetTypeLeisure::Caravan->value,
            AssetTypeLeisure::CamperTrailer->value,
        ]);
    }

    private function isIndustrialOrSpecialised(): bool
    {
        return in_array($this->input->subAssetType, [
            AssetTypeOtherEquipment::IndustrialPlantLathesEtc->value,
            AssetTypeOtherEquipment::SolarEquipment->value,
            AssetTypeOtherEquipment::MedicalEquipment->value,
        ]);
    }

    private function isOfficeOrMiscellaneous(): bool
    {
        return in_array($this->input->subAssetType, [
            AssetTypeOtherEquipment::OfficeEquipmentCopiersEtc->value,
            AssetTypeOtherEquipment::ComputerHardware->value,
            AssetTypeOtherEquipment::OtherNotListed->value,
        ]);
    }

    private function brokerTrailFee(): float
    {
        return $this->getActualBrokerFee() / 11;
    }

    private function tierOneAndTwoLoading(): float
    {
        if (! $this->getRateChartSelection()?->isTierOneOrTierTwo()) {
            return 0;
        }

        return match (true) {
            $this->getActualAgeAndTerm() <= 10 => self::RATE_LOADINGS_TIER_1_AND_2_UNDER_10,
            $this->getActualAgeAndTerm() <= 15 => self::RATE_LOADINGS_TIER_1_AND_2_UNDER_15,
            default => self::RATE_LOADINGS_TIER_1_AND_2,
        };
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
