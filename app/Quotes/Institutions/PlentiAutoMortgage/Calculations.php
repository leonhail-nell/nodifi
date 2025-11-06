<?php

namespace App\Quotes\Institutions\PlentiAutoMortgage;

use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeLeisure;
use App\Quotes\Data\Input;
use App\Quotes\Helpers\Common as CommonHelper;
use Illuminate\Support\Facades\DB;

class Calculations implements Definitions
{
    public function __construct(protected Input $input) {}

    public function getPaymentTerms()
    {
        return ($this->input['payment_terms'] == 'In Arrears') ? 0 : 1;
    }

    public function getAssetType()
    {
        if ($this->input['asset_type'] == 'Motor Vehicle') {
            return 1;
        } elseif (in_array($this->input['sub_asset_type'], ['Camper Trailer', 'Motorhome', 'Caravan'])) {
            return 2;
        } elseif ($this->input['sub_asset_type'] == 'Motorbike - Road Registered') {
            return 3;
        }

        return 0;
    }

    public function getApplicableTier()
    {
        if ($this->getCreditScoreRangeTier() == 10) {
            return 10;
        } elseif ($this->getResidentialStatusTier() == 1) {
            return 1;
        } elseif ($this->isBoarder() == 'Yes' || $this->input['credit_history'] == 'Paid Infringements') {
            return 3;
        }

        return $this->getCreditScoreRangeTier();
    }

    public function getWritingRate()
    {
        return $this->getBaseRate();
    }

    public function getTier()
    {
        return $this->input->isPropertyOwner() ? 1 : $this->getApplicableTier();
    }

    public function getRateColumn()
    {
        $age = $this->input->securityAge();

        if ($age < 4) {
            return 'New to 3 years';
        } elseif ($age < 13) {
            return '4 to 12 years';
        }

        return '13 to 17 years';
    }

    public function getBaseRate()
    {
        $category = $this->input->isPropertyOwner() ? 'asset backed rates' : 'non asset backed rates';

        $result = DB::connection('quotes')->table('plenti_auto_mortgage_base_rates')
            ->where('vehicle_age', $this->getRateColumn())
            ->where('tier', 'Tier '.$this->getTier())
            ->where('category', $category)
            ->first();

        return (! empty($result)) ? $result->rate + array_sum($this->getRateLoadings()) : 0;
    }

    public function getRateLoadings(): array
    {
        return collect([
            'Caravan (non asset backed)' => $this->input->isPropertyOwner() === false && $this->getAssetType() === 2
                ? self::RATE_LOADINGS_CARAVAN_NON_ASSET_BACKED
                : 0.0,
            'Motorbike' => $this->getAssetType() === 3
                ? self::RATE_LOADINGS_MOTORBIKE
                : 0.0,
            'Asset Age at EOT over 15 years' => $this->input->securityAge() >= 15
                ? self::RATE_LOADINGS_ASSET_AGE_EOT_15_YEARS
                : 0.0,
            '7 year term' => $this->getActualTerm() > 60
                ? self::RATE_LOADINGS_SEVEN_YEARS_TERM
                : 0.0,
            'Electric Vehicle Discount' => $this->input['electric_vehicle'] === 'Full Electric'
                ? self::RATE_DISCOUNT_ELECTRIC_VEHICLE
                : 0.0,
        ])
            ->merge($this->dependentRateLoadings())
            ->toArray();
    }

    public function dependentRateLoadings()
    {
        $rate = [];

        // LVR over 115% and Credit score under 600
        $rate['LVR over 115% and Credit score under 600'] = 0;

        if ($this->input['credit_score_range'] < 600
            && $this->input['credit_score_range'] > 1
            && $this->getLTV() > 1.15
        ) {
            $rate['LVR over 115% and Credit score under 600'] = 2;
        }

        // LVR over 115% for Tier 3
        $rate['LVR over 115% for Tier 3'] = 0;

        if ($this->getApplicableTier() == 3 && $this->getLTV() > 1.15) {
            $rate['LVR over 115% for Tier 3'] = 2;
        }

        // LVR over 140% for Dealer Sales for tier 1 and 2
        $rate['LVR over 140% for Dealer Sales for tier 1 and 2'] = 0;

        if ($this->getApplicableTier() != 3
            && $this->input['vendor_type'] == 'Dealer'
            && $this->getLTV() > 1.40
        ) {
            $rate['LVR over 140% for Dealer Sales for tier 1 and 2'] = 1;
        }

        // LVR over 130% for Private Sales for tier 1 and 2
        $rate['LVR over 130% for Private Sales for tier 1 and 2'] = 0;

        if ($this->getApplicableTier() != 3
            && $this->input['vendor_type'] == 'Private Sale'
            && $this->getLTV() > 1.30
        ) {
            $rate['LVR over 130% for Private Sales for tier 1 and 2'] = 1;
        }

        return $rate;
    }

    public function getActualTerm()
    {
        return min(max($this->getMinAllowableTerm(), $this->input['term_requested']), $this->getMaxAllowableTerm());
    }

    public function getMaxAllowableTerm()
    {
        return min($this->getMaxAllowableTermYearOfVehicle(), $this->getMaxAllowableTermRules());
    }

    public function getMaxAllowableTermYearOfVehicle()
    {
        $age = $this->input->securityAge();

        if ($age <= 8) {
            return 84;
        } elseif ($age == 9) {
            return 72;
        } elseif ($age <= 15) {
            return 60;
        } elseif ($age <= 16) {
            return 48;
        } elseif ($age <= 17) {
            return 36;
        }

        return 0;
    }

    public function getMaxAllowableTermRules()
    {
        $rateLoadings = $this->dependentRateLoadings();

        if (($rateLoadings['LVR over 115% and Credit score under 600'] == 2)
            || ($rateLoadings['LVR over 115% for Tier 3'] == 2)
            || ($rateLoadings['LVR over 140% for Dealer Sales for tier 1 and 2'] == 1)
            || ($rateLoadings['LVR over 130% for Private Sales for tier 1 and 2'] == 1)
        ) {
            return 60;
        }

        return 84;
    }

    public function getEmploymentRequirements(): bool
    {
        return match (true) {
            $this->input->termCurrentEmployment <= 0 => true,
            $this->input->employmentType()?->isSelfEmployed() => $this->input->termCurrentEmployment >= 12,
            $this->input->employmentType()?->isCasual() => $this->input->termCurrentEmployment >= 6,
            $this->input->employmentType()?->isPartTime() => $this->input->termCurrentEmployment >= 3,
            default => $this->input->termCurrentEmployment >= 2,
        };
    }

    public function getMaxAllowableLTV()
    {
        // Sale Type Tier 1 and 2
        if ($this->input['vendor_type'] == 'Private Sale') {
            $saleType = 1.5;
        } elseif ($this->input['vendor_type'] == 'Refinance') {
            $saleType = 1.3;
        } else {
            $saleType = 1.8;
        }

        // Tier 3
        $tier = ($this->getApplicableTier() == 3) ? 1.5 : 1.8;

        // Credit Score under 600
        $creditScore = ($this->input['credit_score_range'] < 600 && $this->input['credit_score_range'] > 1) ? 1.5 : 1.8;

        return min($saleType, $tier, $creditScore);
    }

    public function getLTV()
    {
        return ($this->getRetailValue() > 1000) ? round($this->getNAF() / $this->getRetailValue(), 2) : 0;
    }

    public function getNAF()
    {
        return $this->input['amount_required'] + $this->getActualBrokerFee() + $this->getTotalActualFees();
    }

    public function getActualBrokerFee()
    {
        return min($this->getMaximumBrokerFee(), $this->input['requested_broker_fee']);
    }

    public function getTotalActualFees()
    {
        return $this->getLenderFee() + static::PPSR;
    }

    public function getMaxAllowableLend(): float
    {
        return min(
            $this->dealerMaxLendOver140Lvr(),
            $this->creditScoreMaxLendOver115Lvr(),
            $this->privateSaleMaxLendOver130Lvr(),
            $this->privateSaleMaxLend(),
            $this->tier3MaxLend(),
            $this->residentialStatusMaxLend(),
            $this->assetTypeMaxLend(),
        );
    }

    public function getNegativeEquity()
    {
        return $this->input['amount_required'] - $this->input['vehicle_purchase_price'];
    }

    public function getMonthlyPayment()
    {
        return CommonHelper::pmt($this->getWritingRate() / 12, $this->getActualTerm(), $this->getNAF(), $this->getResidualAmount(), $this->getPaymentTerms()) + static::MONTHLY_ACCOUNT_FEE;
    }

    public function getResidualAmount()
    {
        return min($this->input['balloon_requested'], $this->getMaxAllowableResidual());
    }

    public function getRequestedAgeEOT()
    {
        $termYears = $this->input['term_requested'] / 12;

        return $this->input->securityAge() + $termYears;
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    private function dealerMaxLendOver140Lvr(): float
    {
        return ($this->input->vendorType?->isDealer() && $this->getLTV() > 1.4)
            ? $this->getMaxLendOverLVR()
            : self::DEFAULT_MAX_ALLOWABLE_LEND;
    }

    private function creditScoreMaxLendOver115Lvr(): float
    {
        return ($this->input->creditScoreRange < 600 && $this->input->creditScoreRange > 0 && $this->getLTV() > 1.15)
            ? $this->getMaxLendOverLVR()
            : self::DEFAULT_MAX_ALLOWABLE_LEND;
    }

    private function privateSaleMaxLendOver130Lvr(): float
    {
        return ($this->input->vendorType?->isPrivateSale() && $this->getLTV() > 1.3)
            ? $this->getMaxLendOverLVR()
            : self::DEFAULT_MAX_ALLOWABLE_LEND;
    }

    private function privateSaleMaxLend(): float
    {
        return $this->input->vendorType?->isPrivateSale()
            ? self::MAX_ALLOWABLE_LEND_PRIVATE_SALE
            : self::DEFAULT_MAX_ALLOWABLE_LEND;
    }

    private function tier3MaxLend(): float
    {
        return match (true) {
            $this->getApplicableTier() === 3,
            $this->input->creditScoreRange < 600 && $this->input->creditScoreRange > 1 => self::MAX_ALLOWABLE_LEND_TIER_3,
            default => self::DEFAULT_MAX_ALLOWABLE_LEND,
        };
    }

    private function residentialStatusMaxLend(): float
    {
        return match ($this->getAssetType()) {
            2 => self::MAX_ALLOWABLE_LEND_LEISURE_ASSETS,
            3 => self::MAX_ALLOWABLE_LEND_ASSET_MOTORBIKE,
            default => self::DEFAULT_MAX_ALLOWABLE_LEND
        };
    }

    private function assetTypeMaxLend(): float
    {
        return match (true) {
            $this->input->isLivingWithOthers() => self::MAX_ALLOWABLE_LEND_LIVING_WITH_OTHERS,
            $this->input->isPropertyOwner() => self::DEFAULT_MAX_ALLOWABLE_LEND,
            default => self::MAX_ALLOWABLE_LEND_NON_OWNER,
        };
    }

    private function getCreditScoreRangeTier()
    {
        if ($this->input['credit_score_range'] > 749) {
            return 1;
        } elseif (($this->input['credit_score_range'] > 599 && $this->input['credit_score_range'] < 750) || $this->input['credit_score_range'] == 0) {
            return 2;
        } elseif ($this->input['credit_score_range'] > 524 && $this->input['credit_score_range'] < 600) {
            return 3;
        }

        return 10;
    }

    private function getDepositPercentage()
    {
        if ($this->input['vehicle_purchase_price'] == 0) {
            return -1; // -100%
        }

        return $this->input['deposit'] / $this->input['vehicle_purchase_price'];
    }

    private function getResidentialStatusTier()
    {
        if ($this->input->isPropertyOwner()) {
            return 1;
        } elseif ($this->input->isRenter()) {
            if ($this->getDepositPercentage() >= .2) {
                return 1;
            } else {
                return 2;
            }
        }

        return 3;
    }

    private function isBoarder()
    {
        return ($this->input['property_owner'] != 'Yes' && in_array($this->input['residential_status'], ['Boarder', 'Living with Parents'])) ? 'Yes' : 'No';
    }

    private function getMinAllowableTerm()
    {
        $rateLoadings = $this->dependentRateLoadings();

        if (($rateLoadings['LVR over 115% and Credit score under 600'] == 2)
            || ($this->input->securityAge() > 13)
            || ($rateLoadings['LVR over 115% for Tier 3'] == 2)
            || ($rateLoadings['LVR over 140% for Dealer Sales for tier 1 and 2'] == 1)
            || ($rateLoadings['LVR over 130% for Private Sales for tier 1 and 2'] == 1)
        ) {
            return 36;
        }

        return 24;
    }

    private function getRetailValue()
    {
        return $this->input['vehicle_condition'] == 'New'
            ? (isset($this->input['dealer_retail']) ? $this->input['dealer_retail'] : 0)
            : (isset($this->input['retail_value']) ? $this->input['retail_value'] : 0);
    }

    private function getMaximumBrokerFee()
    {
        if ($this->input['amount_required'] > 35000) {
            return 2500;
        } elseif ($this->input['amount_required'] < 35000 && $this->input['amount_required'] > 19999) {
            return 2000;
        } elseif ($this->input['amount_required'] < 20000 && $this->input['amount_required'] > 9999) {
            return 1500;
        }

        return 990;
    }

    private function getLenderFee()
    {
        if ($this->input['sub_asset_type'] == 'Motorbike - Road Registered') {
            if ($this->input['vendor_type'] == 'Dealer') {
                return 299;
            } else {
                return 399;
            }
        }

        return ($this->input['vendor_type'] == 'Dealer') ? 499 : 599;
    }

    private function getMaxLendOverLVR(): float
    {
        return match (true) {
            $this->input->assetType === AssetType::MotorVehicle->value => self::MAX_ALLOWABLE_LEND_OVER_LVR_MOTOR_VEHICLE,
            in_array($this->input->subAssetType, [
                AssetTypeLeisure::CamperTrailer->value,
                AssetTypeLeisure::Caravan->value,
            ]) => self::MAX_ALLOWABLE_LEND_OVER_LVR_CARAVAN,
            $this->input->subAssetType === AssetTypeLeisure::MotorbikeRoadRegistered->value => self::MAX_ALLOWABLE_LEND_OVER_LVR_MOTORBIKE,
            default => self::DEFAULT_MAX_ALLOWABLE_LEND
        };
    }

    private function getMaxAllowableResidual()
    {
        if ($this->getRequestedAgeEOT() < 10 || $this->getAssetType() == 1) {
            return $this->input['amount_required'] * $this->getResidualAllowedPercentage();
        }
    }

    private function getResidualAllowedPercentage()
    {
        $assetTypeRow = ($this->input['asset_type'] == 'Motor Vehicle') ? 'Motor Vehicles' : 'All Others';
        $termColumn = ($this->getActualTerm() > 60) ? '>60' : $this->getActualTerm();

        $result = DB::connection('quotes')->table('plenti_auto_mortgage_allowable_residuals')
            ->where('type', $assetTypeRow)
            ->where('age', $termColumn)
            ->first();

        return (! empty($result)) ? $result->residual / 100 : 0;
    }

    private function getComparisonRatePMT()
    {
        $pv = -30000 - $this->getTotalActualFees();

        return CommonHelper::pmt($this->getWritingRate() / 12, 60, -$pv, 0, 0) + static::MONTHLY_ACCOUNT_FEE;
    }
}
