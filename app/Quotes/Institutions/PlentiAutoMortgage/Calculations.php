<?php

namespace App\Quotes\Institutions\PlentiAutoMortgage;

use App\Quotes\Helpers\Common as CommonHelper;
use Illuminate\Support\Facades\DB;

class Calculations
{
    protected $inputs;

    protected $constants;

    public function __construct($inputs, $constants)
    {
        $this->inputs = $inputs;
        $this->constants = $constants;
    }

    public function getPaymentTerms()
    {
        return ($this->inputs['payment_terms'] == 'In Arrears') ? 0 : 1;
    }

    public function getAssetType()
    {
        if ($this->inputs['asset_type'] == 'Motor Vehicle') {
            return 1;
        } elseif (in_array($this->inputs['sub_asset_type'], ['Camper Trailer', 'Motorhome', 'Caravan'])) {
            return 2;
        } elseif ($this->inputs['sub_asset_type'] == 'Motorbike - Road Registered') {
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
        } elseif ($this->isBoarder() == 'Yes' || $this->inputs['credit_history'] == 'Paid Infringements') {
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
        return ($this->isPropertyOwner() == 'Yes') ? 1 : $this->getApplicableTier();
    }

    public function getRateColumn()
    {
        if ($this->constants['vehicle_age'] < 4) {
            return 'New to 3 years';
        } elseif ($this->constants['vehicle_age'] < 13) {
            return '4 to 12 years';
        }

        return '13 to 17 years';
    }

    public function getBaseRate()
    {
        $category = ($this->isPropertyOwner() == 'Yes') ? 'asset backed rates' : 'non asset backed rates';

        $result = DB::connection('quotes')->table('plenti_auto_mortgage_base_rates')
            ->where('vehicle_age', $this->getRateColumn())
            ->where('tier', 'Tier '.$this->getTier())
            ->where('category', $category)
            ->first();

        return (! empty($result)) ? $result->rate + array_sum($this->getRateLoadings()) : 0;
    }

    public function getRateLoadings()
    {
        $assetType = $this->getAssetType();
        $rate = [];

        // Caravan (non asset backed)
        $rate['Caravan (non asset backed)'] = 0;

        if ($this->isPropertyOwner() == 'No' && $assetType == 2) {
            $rate['Caravan (non asset backed)'] = .75;
        }

        // MotorBike
        $rate['MotorBike'] = 0;

        if ($assetType == 3) {
            $rate['MotorBike'] = 1;
        }

        // Asset Age at end of term over 15 years
        $rate['Asset Age at end of term over 15 years'] = 0;

        if ($this->constants['vehicle_age'] >= 15) {
            $rate['Asset Age at end of term over 15 years'] = 2;
        }

        // 7 year term
        $rate['7 year term'] = 0;

        if ($this->getActualTerm() > 60) {
            $rate['7 year term'] = .5;
        }

        // Electric Vehicle Disount
        $rate['Electric Vehicle Disount'] = (data_get($this->inputs, 'electric_vehicle') !== 'No') ? -.5 : 0;

        return array_merge($rate, $this->dependentRateLoadings());
    }

    public function dependentRateLoadings()
    {
        $rate = [];

        // LVR over 115% and Credit score under 600
        $rate['LVR over 115% and Credit score under 600'] = 0;

        if ($this->inputs['credit_score_range'] < 600
            && $this->inputs['credit_score_range'] > 1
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
            && $this->inputs['vendor_type'] == 'Dealer'
            && $this->getLTV() > 1.40
        ) {
            $rate['LVR over 140% for Dealer Sales for tier 1 and 2'] = 1;
        }

        // LVR over 130% for Private Sales for tier 1 and 2
        $rate['LVR over 130% for Private Sales for tier 1 and 2'] = 0;

        if ($this->getApplicableTier() != 3
            && $this->inputs['vendor_type'] == 'Private Sale'
            && $this->getLTV() > 1.30
        ) {
            $rate['LVR over 130% for Private Sales for tier 1 and 2'] = 1;
        }

        return $rate;
    }

    public function getActualTerm()
    {
        return min(max($this->getMinAllowableTerm(), $this->inputs['term_requested']), $this->getMaxAllowableTerm());
    }

    public function getMaxAllowableTerm()
    {
        return min($this->getMaxAllowableTermYearOfVehicle(), $this->getMaxAllowableTermRules());
    }

    public function getMaxAllowableTermYearOfVehicle()
    {
        if ($this->constants['vehicle_age'] <= 8) {
            return 84;
        } elseif ($this->constants['vehicle_age'] == 9) {
            return 72;
        } elseif ($this->constants['vehicle_age'] <= 15) {
            return 60;
        } elseif ($this->constants['vehicle_age'] <= 16) {
            return 48;
        } elseif ($this->constants['vehicle_age'] <= 17) {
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

    public function getEmploymentRequirements()
    {
        $employmentRequirements = [];

        // Full Time: Must be min 3m
        $employmentRequirements['Full Time'] = ! ($this->inputs['term_current_employment'] > 0 && $this->inputs['term_current_employment'] < 2);

        // Part Time: Must be min 6m
        $employmentRequirements['Part Time'] = ! ($this->inputs['term_current_employment'] > 0 && $this->inputs['term_current_employment'] < 6);

        // Casual: Must be min 12m
        $employmentRequirements['Casual'] = ! ($this->inputs['term_current_employment'] > 0 && $this->inputs['term_current_employment'] < 12);

        // Self Employed: Must be min 12m
        $employmentRequirements['Self Employed'] = ! ($this->inputs['term_current_employment'] > 0 && $this->inputs['term_current_employment'] < 12);

        $employmentType = (strpos($key = $this->inputs['employment_type'], 'Self Employed') !== false) ? 'Self Employed' : $key;

        return $employmentRequirements[$employmentType] ?? $employmentRequirements['Full Time'];
    }

    public function getMaxAllowableLTV()
    {
        // Sale Type Tier 1 and 2
        if ($this->inputs['vendor_type'] == 'Private Sale') {
            $saleType = 1.5;
        } elseif ($this->inputs['vendor_type'] == 'Refinance') {
            $saleType = 1.3;
        } else {
            $saleType = 1.8;
        }

        // Tier 3
        $tier = ($this->getApplicableTier() == 3) ? 1.5 : 1.8;

        // Credit Score under 600
        $creditScore = ($this->inputs['credit_score_range'] < 600 && $this->inputs['credit_score_range'] > 1) ? 1.5 : 1.8;

        return min($saleType, $tier, $creditScore);
    }

    public function getLTV()
    {
        return ($this->getRetailValue() > 1000) ? round($this->getNAF() / $this->getRetailValue(), 2) : 0;
    }

    public function getNAF()
    {
        return $this->inputs['amount_required'] + $this->getActualBrokerFee() + $this->getTotalActualFees();
    }

    public function getActualBrokerFee()
    {
        return min($this->getMaximumBrokerFee(), $this->inputs['requested_broker_fee']);
    }

    public function getTotalActualFees()
    {
        return $this->getLenderFee() + $this->constants['ppsr'];
    }

    public function getMaxAllowableLend()
    {
        // Max lend if over 140% LVR (dealer)
        $over140 = ($this->inputs['vendor_type'] == 'Dealer' && $this->getLTV() > 1.4) ? $this->getMaxLendOverLVR() : 125000;

        // Max lend if over 115% LVR (with credit score under 600)
        $over115 = ($this->inputs['credit_score_range'] < 600 && $this->inputs['credit_score_range'] > 0 && $this->getLTV() > 1.15) ? $this->getMaxLendOverLVR() : 125000;

        // Max lend if over 130% LVR (private sale)
        $lvr115 = ($this->inputs['vendor_type'] == 'Private Sale' && $this->getLTV() > 1.3) ? $this->getMaxLendOverLVR() : 125000;

        // Max Lend for pirvate sales
        $privateSale = ($this->inputs['vendor_type'] == 'Private Sale') ? 100000 : 125000;

        // Max Loan for Tier 3
        $tier3 = ($this->getApplicableTier() == 3 && $this->inputs['credit_score_range'] < 600 && $this->inputs['credit_score_range'] > 1)
                    ? 40000
                    : 125000;

        // Max Lend (Resi Status)
        $resiStatus = 125000;

        if ($this->isPropertyOwner() == 'Yes') {
            $resiStatus = 125000;
        } elseif (in_array($this->inputs['residential_status'], ['Boarder', 'Living With Parents'])) {
            $resiStatus = 30000;
        } elseif (! in_array($this->inputs['residential_status'], ['Mortgage', 'Own Outright'])) {
            $resiStatus = 100000;
        }

        // Max Lend for Asset
        $asset = 125000;

        if ($this->getAssetType() == 2) {
            $asset = 110000;
        } elseif ($this->getAssetType() == 3) {
            $asset = 50000;
        }

        return min($over140, $over115, $lvr115, $privateSale, $tier3, $resiStatus, $asset);
    }

    public function getNegativeEquity()
    {
        return $this->inputs['amount_required'] - $this->inputs['vehicle_purchase_price'];
    }

    public function getMonthlyPayment()
    {
        return CommonHelper::pmt($this->getWritingRate() / 12, $this->getActualTerm(), $this->getNAF(), $this->getResidualAmount(), $this->getPaymentTerms()) + $this->constants['monthly_account_fee'];
    }

    public function getResidualAmount()
    {
        return min($this->inputs['balloon_requested'], $this->getMaxAllowableResidual());
    }

    public function getRequestedAgeEOT()
    {
        $termYears = $this->inputs['term_requested'] / 12;

        return $this->constants['vehicle_age'] + $termYears;
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    private function isPropertyOwner()
    {
        return (in_array($this->inputs['residential_status'], ['Mortgage', 'Own Outright']) || $this->inputs['property_owner'] == 'Yes')
                ? 'Yes' : 'No';
    }

    private function getCreditScoreRangeTier()
    {
        if ($this->inputs['credit_score_range'] > 749) {
            return 1;
        } elseif (($this->inputs['credit_score_range'] > 599 && $this->inputs['credit_score_range'] < 750) || $this->inputs['credit_score_range'] == 0) {
            return 2;
        } elseif ($this->inputs['credit_score_range'] > 524 && $this->inputs['credit_score_range'] < 600) {
            return 3;
        }

        return 10;
    }

    private function getDepositPercentage()
    {
        if ($this->inputs['vehicle_purchase_price'] == 0) {
            return -1; // -100%
        }

        return $this->inputs['deposit'] / $this->inputs['vehicle_purchase_price'];
    }

    private function getResidentialStatusTier()
    {
        if ($this->isPropertyOwner() == 'Yes') {
            return 1;
        } elseif (in_array($this->inputs['residential_status'], ['Renter Agent', 'Renter Private'])) {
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
        return ($this->inputs['property_owner'] != 'Yes' && in_array($this->inputs['residential_status'], ['Boarder', 'Living with Parents'])) ? 'Yes' : 'No';
    }

    private function getMinAllowableTerm()
    {
        $rateLoadings = $this->dependentRateLoadings();

        if (($rateLoadings['LVR over 115% and Credit score under 600'] == 2)
            || ($this->constants['vehicle_age'] > 13)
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
        return $this->inputs['vehicle_condition'] == 'New'
            ? (isset($this->inputs['dealer_retail']) ? $this->inputs['dealer_retail'] : 0)
            : (isset($this->inputs['retail_value']) ? $this->inputs['retail_value'] : 0);
    }

    private function getMaximumBrokerFee()
    {
        if ($this->inputs['amount_required'] > 35000) {
            return 2500;
        } elseif ($this->inputs['amount_required'] < 35000 && $this->inputs['amount_required'] > 19999) {
            return 2000;
        } elseif ($this->inputs['amount_required'] < 20000 && $this->inputs['amount_required'] > 9999) {
            return 1500;
        }

        return 990;
    }

    private function getLenderFee()
    {
        if ($this->inputs['sub_asset_type'] == 'Motorbike - Road Registered') {
            if ($this->inputs['vendor_type'] == 'Dealer') {
                return 299;
            } else {
                return 399;
            }
        }

        return ($this->inputs['vendor_type'] == 'Dealer') ? 499 : 599;
    }

    private function getMaxLendOverLVR()
    {
        if ($this->inputs['asset_type'] == 'Motor Vehicle') {
            return 50000;
        } elseif (in_array($this->inputs['sub_asset_type'], ['Camper Trailer', 'Caravan'])) {
            return 30000;
        } elseif ($this->inputs['sub_asset_type'] == 'Motorbike - Road Registered') {
            return 20000;
        }

        return 125000;
    }

    private function getMaxAllowableResidual()
    {
        if ($this->getRequestedAgeEOT() < 10 || $this->getAssetType() == 1) {
            return $this->inputs['amount_required'] * $this->getResidualAllowedPercentage();
        }
    }

    private function getResidualAllowedPercentage()
    {
        $assetTypeRow = ($this->inputs['asset_type'] == 'Motor Vehicle') ? 'Motor Vehicles' : 'All Others';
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

        return CommonHelper::pmt($this->getWritingRate() / 12, 60, -$pv, 0, 0) + $this->constants['monthly_account_fee'];
    }
}
