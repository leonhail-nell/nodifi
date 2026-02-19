<?php

namespace App\Quotes\Institutions\Angle;

use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeHeavyVehicle;
use App\Enums\Quote\AssetTypeLeisure;
use App\Enums\Quote\AssetTypeOtherEquipment;
use App\Quotes\Data\Input;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\Angle\Enums\AgeTerm;
use App\Quotes\Institutions\Angle\Enums\AssetCategory;
use App\Quotes\Models\Rates\AngleBaseRate;
use Illuminate\Support\Facades\DB;

class Calculations implements Definitions
{
    public function __construct(protected Input $input) {}

    public function getPaymentTerms()
    {
        return ($this->input['payment_terms'] == 'In Arrears') ? 0 : 1;
    }

    public function isSelfDec()
    {
        return ($this->input['business_income_verification_method'] == 'Self Declaration') ? 'Yes' : 'No';
    }

    public function getTotalActualLenderFees()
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

    public function getMaxAgeEOT(): int
    {
        $assetCategory = $this->getAssetCategory();

        return match (true) {
            $assetCategory === AssetCategory::SecondaryNonPropertyOwner,
            $assetCategory === AssetCategory::TertiaryPropertyOwner,
            $assetCategory === AssetCategory::TertiaryNonPropertyOwner => self::MAX_AGE_EOT_LOW,
            $this->input->abnRegisteredTerm < 2 && $this->input->abnRegisteredTerm > 0,
            $assetCategory === AssetCategory::SecondaryPropertyOwner => self::MAX_AGE_EOT_MEDIUM,
            $assetCategory === AssetCategory::MotorVehicleAndPrimaryNonPropertyOwner => self::MAX_AGE_EOT_HIGH,
            default => self::MAX_AGE_EOT_VERY_HIGH
        };
    }

    public function getRequestedAgeEOT()
    {
        $termYears = $this->input['term_requested'] / 12;

        return $this->input->securityAge() + $termYears;
    }

    public function getAdjustedAcceptableAgeTerm()
    {
        if ($this->getRequestedAgeEOT() <= $this->getMaxAgeEOT()) {
            $ageTerm = $this->input['term_requested'];
        } else {
            $termYears = $this->input['term_requested'] / 12;
            $ageTerm = ($termYears - ($this->getRequestedAgeEOT() - $this->getMaxAgeEOT())) * 12;
        }

        $maxRange = ($this->input['vendor_type'] == 'Refinance') ? 12 : 36;

        return max(min($ageTerm, 84), $maxRange);
    }

    public function getAdjustedAgeEOT()
    {
        return $this->input->securityAge() + ($this->getAdjustedAcceptableAgeTerm() / 12);
    }

    public function getMaxAgeBasedOnAsset()
    {
        if ($this->getResidenceDetailed() == 'Mortgage' && $this->input['asset_type'] == 'Motor Vehicle') {
            return 84;
        }

        if ($this->getAssetCategory() === AssetCategory::MotorVehicleAndPrimaryPropertyOwner) {
            return 72;
        }

        return 60;
    }

    public function getActualTerm()
    {
        return min($this->getAdjustedAcceptableAgeTerm(), $this->getMaxAgeBasedOnAsset());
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
        return $this->getLTVOffRetail();
    }

    public function getMaxAllowableLTV()
    {
        return 1.20;
    }

    public function getResidualAllowedPercentage()
    {
        $term = (int) $this->getActualTerm();

        if ($term > 60) {
            $term = '>60';
        }

        if ($this->productCanHaveBalloon() == 'Yes') {
            $residual = DB::connection('quotes')->table('angle_allowable_residual')
                ->where('type', 'All Assets')
                ->where('age', (string) $term)
                ->value('residual') ?: 0;

            return $residual / 100;
        }
    }

    public function productCanHaveBalloon()
    {
        if ($this->input->securityAge() < 6) {
            return 'Yes';
        }

        return 'No';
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
        return $this->getNafBeforeFees() + $this->getActualBrokerFee() + $this->getTotalActualLenderFees();
    }

    public function getDepositPercent()
    {
        return ($this->input['vehicle_purchase_price'] != 0) ? ($this->input['deposit'] + $this->input['trade_in_amount'] - $this->input['payout_amount']) / $this->input['vehicle_purchase_price'] : 0;
    }

    public function getResidenceDetailed()
    {
        return match (true) {
            $this->input->isPropertyOwner() => 'Mortgage',
            $this->input->isRenter() => 'Renter',
            default => 'Boarder,'
        };
    }

    public function isMotorbike()
    {
        return ($this->input['sub_asset_type'] == 'Motorbike - Road Registered' || $this->input['sub_asset_type'] == 'Trail Bike - Unregistered') ? 2 : 0;
    }

    public function isCaravan()
    {
        return ($this->input['sub_asset_type'] == 'Caravan' || $this->input['sub_asset_type'] == 'Camper Trailer' || $this->input['sub_asset_type'] == 'Motorhome') ? 3 : 0;
    }

    public function isMarine()
    {
        return ($this->input['sub_asset_type'] == 'Boat - Trailered' || $this->input['sub_asset_type'] == 'Boat - Moared' || $this->input['sub_asset_type'] == 'Jetski') ? 4 : 0;
    }

    public function getAssetCategory(): ?AssetCategory
    {
        if ($this->input->isPropertyOwner()) {
            return match (true) {
                $this->isPrimaryAssets(),
                $this->input->subAssetType === AssetTypeHeavyVehicle::PrimeMover->value => AssetCategory::MotorVehicleAndPrimaryPropertyOwner,
                $this->isSecondaryAssets() => AssetCategory::SecondaryPropertyOwner,
                $this->isTertiaryAssets() => AssetCategory::TertiaryPropertyOwner,
                default => null,
            };
        }

        return match (true) {
            $this->isPrimaryAssets(),
            $this->input->subAssetType === AssetTypeHeavyVehicle::PrimeMover->value => AssetCategory::MotorVehicleAndPrimaryNonPropertyOwner,
            $this->isSecondaryAssets() => AssetCategory::SecondaryNonPropertyOwner,
            $this->isTertiaryAssets() => AssetCategory::TertiaryNonPropertyOwner,
            default => null,
        };
    }

    public function getRateColumn(): AgeTerm
    {
        return match (true) {
            $this->isAPlusEligible() => AgeTerm::APlusRate,
            $this->isAPlusDoubleEligible() => AgeTerm::ADoublePlus,
            $this->input->abnRegisteredTerm < 2 && $this->input->abnRegisteredTerm > 0 => AgeTerm::AbnUnderTwoYearsEotFifteen,
            $this->input->abnRegisteredTerm >= 2 && $this->input->gstRegisteredTerm < 1 => AgeTerm::AbnOverTwoYearsNoGst,
            $this->getAdjustedAgeEOT() <= 10 => AgeTerm::AbnOverTwoYearsEotTen,
            $this->getAdjustedAgeEOT() <= 15 => AgeTerm::AbnOverTwoYearsEotFifteen,
            $this->getAdjustedAgeEOT() <= 20 => AgeTerm::AbnOverTwoYearsEotTwenty,
            default => AgeTerm::AbnOverTwoYearsEotTwentyFive
        };
    }

    public function isBikeBoatPrimeMover()
    {
        return ($this->isMotorbike() > 0 || $this->isMarine() > 0 || $this->input['sub_asset_type'] == 'Prime Mover') ? 'Yes' : 'No';
    }

    public function getMinAllowableCreditScore()
    {
        $naf = $this->getNaf();

        if ($naf < 150001) {
            return 500;
        } elseif ($naf > 150000 && $naf < 250001) {
            return 550;
        } elseif ($naf > 250000) {
            return 650;
        }
    }

    public function getMinAllowableCreditScoreSelfDec()
    {
        $naf = $this->getNaf();

        if ($naf < 150001) {
            return 550;
        }

        return 600;
    }

    public function getAbnZeroTwo()
    {
        return ($this->input['abn_registered_term'] != 0 && $this->input['abn_registered_term'] < 2) ? 'Yes' : 'No';
    }

    public function getBaseRate()
    {
        $rate = AngleBaseRate::where([
            'asset_category' => $this->getAssetCategory(),
            'age' => $this->getRateColumn(),
        ])->value('rate') ?: 0;

        return $rate > 0 ? ($rate + $this->primeMoverRateLoading()) : 0.0;
    }

    public function getBrokerageLoading()
    {
        $lenderRate = $this->getBaseRate();
        $nafBeforeFees = $this->getNafBeforeFees();
        $naf = $this->getNaf();

        $actualTerm = $this->getActualTerm();
        $residualAmount = (empty($this->getResidualAmount())) ? 0 : $this->getResidualAmount();
        $paymentTerms = $this->getPaymentTerms();

        $brokerageLoading = [];

        for ($i = 0; $i < 9; $i++) {
            $brokerageLoading['earn_including_gst'][$i] = $i;
            $brokerageLoading['max_earn_inc_gst'][$i] = $nafBeforeFees * ($i / 100);
            $brokerageLoading['max_earn_naf'][$i] = $brokerageLoading['max_earn_inc_gst'][$i] + $naf;

            $brokerageLoading['max_earn_payment'][$i] = CommonHelper::pmt($lenderRate / 12, $actualTerm, $brokerageLoading['max_earn_naf'][$i], $residualAmount, $paymentTerms);
            $brokerageLoading['max_rate_to_customer'][$i] = CommonHelper::rate($actualTerm, $brokerageLoading['max_earn_payment'][$i], $naf, $residualAmount, $paymentTerms) * 12;
        }

        return $brokerageLoading;
    }

    public function getActualWritingRate()
    {
        $baseRate = $this->getBaseRate();
        $brokerageLoadings = $this->getBrokerageLoading();
        $brokerageLoadings['max_rate_to_customer'][0] = $baseRate;
        $maxRateToCustomer = array_reverse($brokerageLoadings['max_rate_to_customer']);

        foreach ($maxRateToCustomer as $key => $rate) {
            if ($this->input['requested_writing_rate'] >= $rate) {
                return $rate;
            }
        }

        return $baseRate;
    }

    public function getBrokerageRow()
    {
        return round($this->getActualWritingRate(), 2);
    }

    public function getActualBrokerageIncGst()
    {
        $brokerageLoadings = $this->getBrokerageLoading();
        $actualWritingRate = $this->getActualWritingRate();
        $found = 0;

        foreach ($brokerageLoadings as $brokerageLoading) {
            if (! empty(array_search($actualWritingRate, $brokerageLoading))) {
                $found = array_search($actualWritingRate, $brokerageLoading);
            }
        }

        return $brokerageLoadings['max_earn_inc_gst'][$found];
    }

    public function getMonthlyPayment($rate, $type)
    {
        $nper = $this->getActualTerm();
        $pv = $this->getNaf();
        $fv = empty($this->getResidualAmount()) ? 0 : $this->getResidualAmount();

        if ($type == 'actual') {
            if (! InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
                return $this->getAsPercentage()['payment'] + static::MONTHLY_ACCOUNT_FEE;
            }
        }

        return round((CommonHelper::pmt($rate / 12, $nper, $pv, $fv, $this->getPaymentTerms()) + static::MONTHLY_ACCOUNT_FEE), 2);
    }

    public function getCommisionIncGST($rates, $type)
    {
        $brokerageLoadings = $this->getBrokerageLoading();

        switch ($type) {
            case 'actual':
                return (InputHelper::checkInputValue($this->input, 'requested_writing_rate'))
                    ? $this->getActualBrokerageIncGst() : $this->getAsPercentageOrDollar()['brokerage'];

            case 'base':
                return $brokerageLoadings['max_earn_inc_gst'][0];

            case 'max':
                return $brokerageLoadings['max_earn_inc_gst'][(count($brokerageLoadings['max_earn_inc_gst']) - 1)];

            default:
                return 0;
        }
    }

    public function getRates()
    {
        $brokerageLoadings = $this->getBrokerageLoading();

        return [
            'actual' => [
                'base-rate' => (float) $this->getBaseRate(),
                'customer-rate' => (float) (InputHelper::checkInputValue($this->input, 'requested_writing_rate')
                    ? $this->getActualWritingRate() : $this->getAsPercentage()['customer_rate']),
            ],
            'base' => [
                'base-rate' => (float) $this->getBaseRate(),
                'customer-rate' => (float) $this->getBaseRate(),
            ],
            'max' => [
                'base-rate' => (float) $this->getBaseRate(),
                'customer-rate' => (float) $brokerageLoadings['max_rate_to_customer'][(count($brokerageLoadings['max_rate_to_customer']) - 1)],
            ],
        ];
    }

    public function isAPlusEligible()
    {
        return $this->input->abnRegisteredTerm >= 4
            && $this->input->gstRegisteredTerm >= 2
            && $this->getRequestedAgeEOT() <= 10
            && $this->input->creditScoreRange >= 600
            && AssetCategory::tryFromNull($this->getAssetCategory()?->value)?->isNonTertiaryAssets();
    }

    public function isAPlusDoubleEligible()
    {
        return $this->input->abnRegisteredTerm >= 8
            && $this->input->gstRegisteredTerm >= 4
            && $this->input->securityAge() <= 3
            && $this->input->creditScoreRange >= 600
            && AssetCategory::tryFromNull($this->getAssetCategory()?->value)?->isNonTertiaryAssets();
    }

    public function getMaxLend(): float
    {
        return min([
            $this->maxLendAsset(),
            $this->maxLendCreditScore(),
            $this->maxLendPropertyOwnership(),
            $this->maxLendAbnLength(),
        ]);
    }

    private function primeMoverRateLoading(): float
    {
        return ($this->input->subAssetType === AssetTypeHeavyVehicle::PrimeMover->value)
            ? self::RATE_LOADING_PRIME_MOVER
            : 0.0;
    }

    private function maxLendAsset(): float
    {
        $businessIncomeVerification = $this->input->businessIncomeVerificationMethod();

        if ($businessIncomeVerification?->isSelfDeclaration()) {
            return match (true) {
                $this->isTertiaryAssets() => self::MAX_LEND_ASSET_SELF_DEC_TERTIARY,
                $this->input->assetType === AssetType::MotorVehicle->value => self::MAX_LEND_ASSET_SELF_DEC_MOTOR_VEHICLE,
                default => self::MAX_LEND_ASSET_SELF_DEC,
            };
        }

        if ($businessIncomeVerification?->isLiteDocumentation()) {
            return match (true) {
                $this->input->assetType === AssetType::MotorVehicle->value,
                $this->isTertiaryAssets() => self::MAX_LEND_ASSET_LITE_DOC_MOTOR_VEHICLE_TERTIARY,
                default => self::MAX_LEND_ASSET_LITE_DOC,
            };
        }

        return self::MAX_LEND_ASSET_DEFAULT;
    }

    private function maxLendCreditScore(): float
    {
        return match (true) {
            $this->input->creditScoreRange >= 650 => self::MAX_LEND_CREDIT_SCORE_OVER_650,
            $this->input->creditScoreRange >= 550 => self::MAX_LEND_CREDIT_SCORE_OVER_550,
            default => self::MAX_LEND_ASSET_DEFAULT,
        };
    }

    private function maxLendPropertyOwnership(): float
    {
        if ($this->input->businessIncomeVerificationMethod()?->isSelfDeclaration()) {
            return $this->input->isPropertyOwner()
                ? self::MAX_LEND_PROPERTY_OWNER_SELF_DEC
                : self::MAX_LEND_NON_PROPERTY_OWNER_SELF_DEC;
        }

        return self::MAX_LEND_PROPERTY_OWNER_DEFAULT;
    }

    private function maxLendAbnLength(): float
    {
        if ($this->input->businessIncomeVerificationMethod()?->isSelfDeclaration()) {
            return $this->input->abnRegisteredTerm >= 3
                ? self::MAX_LEND_ABN_HIGH
                : self::MAX_LEND_ABN_LOW;
        }

        return self::MAX_LEND_ABN_STANDARD;
    }

    private function isPrimaryAssets(): bool
    {
        return in_array(AssetType::tryFrom($this->input->assetType), [
            AssetType::MotorVehicle,
            AssetType::HeavyVehicles,
            AssetType::AgriculturalMachinery,
            AssetType::YellowGoods,
        ]) || in_array($this->input->subAssetType, [
            AssetTypeOtherEquipment::MaterialHandlingForkLiftsEtc->value,
            AssetTypeLeisure::Caravan->value,
            AssetTypeLeisure::CamperTrailer->value,
        ]);
    }

    private function isSecondaryAssets(): bool
    {
        return in_array(AssetTypeOtherEquipment::tryFrom($this->input->subAssetType), [
            AssetTypeOtherEquipment::IndustrialPlantLathesEtc,
            AssetTypeOtherEquipment::MedicalEquipment,
        ]);
    }

    private function isTertiaryAssets(): bool
    {
        return in_array(AssetTypeOtherEquipment::tryFrom($this->input->subAssetType), [
            AssetTypeOtherEquipment::OfficeEquipmentCopiersEtc,
            AssetTypeOtherEquipment::OtherNotListed,
            AssetTypeOtherEquipment::ComputerHardware,
            AssetTypeOtherEquipment::SolarEquipment,
            AssetTypeOtherEquipment::POSSystems,
        ]);
    }

    private function getAsPercentageOrDollar()
    {
        $variables = [];

        $variables['max_brokerage'] = 8;

        $variables['requested'] = ((InputHelper::checkInputValue($this->input, 'brokerage_amount')) ? $this->input['brokerage_amount'] / $this->getNafBeforeFees() : 0) * 100;

        $variables['actual'] = min($variables['max_brokerage'], $variables['requested']);

        $variables['brokerage'] = $variables['actual'] / 100 * $this->getNafBeforeFees();

        return $variables;
    }

    private function getAsPercentage()
    {
        $variables = [];

        $actualTerm = $this->getActualTerm();
        $naf = $this->getNaf();
        $residualAmount = $this->getResidualAmount();
        $paymentTerms = $this->getPaymentTerms();

        $variables['lender_rate'] = $this->getBaseRate();

        $variables['naf_inc_brokerage'] = $naf + $this->getAsPercentageOrDollar()['brokerage'];

        $variables['payment'] = CommonHelper::pmt($variables['lender_rate'] / 12, $actualTerm, $variables['naf_inc_brokerage'], $residualAmount, $paymentTerms);

        $variables['customer_rate'] = CommonHelper::rate($actualTerm, $variables['payment'], $naf, $residualAmount, $paymentTerms) * 12;

        return $variables;
    }
}
