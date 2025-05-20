<?php

namespace App\Quotes\Institutions\PlentiAutoMortgage;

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
            'Caravan (non asset backed)' => $this->input->isPropertyOwner() === false && $this->getAssetType() === 2 ? 'caravanNonAssetBacked' : null,
            'Motorbike' => $this->getAssetType() === 3 ? 'motorbike' : null,
            'Asset Age at EOT over 15 years' => $this->input->securityAge() >= 15 ? 'assetAgeEot15years' : null,
            '7 year term' => $this->getActualTerm() > 60 ? 'sevenYearTerm' : null,
            'Electric Vehicle Discount' => $this->input['electric_vehicle'] === 'Full Electric' ? 'electricVehicleDiscount' : null,
        ])
            ->map(fn ($key) => static::RATE_LOADINGS[$key] ?? 0.0)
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

    public function getEmploymentRequirements()
    {
        $employmentRequirements = [];

        // Full Time: Must be min 3m
        $employmentRequirements['Full Time'] = ! ($this->input['term_current_employment'] > 0 && $this->input['term_current_employment'] < 2);

        // Part Time: Must be min 6m
        $employmentRequirements['Part Time'] = ! ($this->input['term_current_employment'] > 0 && $this->input['term_current_employment'] < 6);

        // Casual: Must be min 12m
        $employmentRequirements['Casual'] = ! ($this->input['term_current_employment'] > 0 && $this->input['term_current_employment'] < 12);

        // Self Employed: Must be min 12m
        $employmentRequirements['Self Employed'] = ! ($this->input['term_current_employment'] > 0 && $this->input['term_current_employment'] < 12);

        $employmentType = (strpos($key = $this->input['employment_type'], 'Self Employed') !== false) ? 'Self Employed' : $key;

        return $employmentRequirements[$employmentType] ?? $employmentRequirements['Full Time'];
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

    public function getMaxAllowableLend()
    {
        // Max lend if over 140% LVR (dealer)
        $over140 = ($this->input['vendor_type'] == 'Dealer' && $this->getLTV() > 1.4) ? $this->getMaxLendOverLVR() : 125000;

        // Max lend if over 115% LVR (with credit score under 600)
        $over115 = ($this->input['credit_score_range'] < 600 && $this->input['credit_score_range'] > 0 && $this->getLTV() > 1.15) ? $this->getMaxLendOverLVR() : 125000;

        // Max lend if over 130% LVR (private sale)
        $lvr115 = ($this->input['vendor_type'] == 'Private Sale' && $this->getLTV() > 1.3) ? $this->getMaxLendOverLVR() : 125000;

        // Max Lend for pirvate sales
        $privateSale = ($this->input['vendor_type'] == 'Private Sale') ? 100000 : 125000;

        // Max Loan for Tier 3
        $tier3 = ($this->getApplicableTier() == 3 && $this->input['credit_score_range'] < 600 && $this->input['credit_score_range'] > 1)
                    ? 40000
                    : 125000;

        // Max Lend (Resi Status)
        $resiStatus = 125000;

        if ($this->input->isPropertyOwner()) {
            $resiStatus = 125000;
        } elseif (in_array($this->input['residential_status'], ['Boarder', 'Living With Parents'])) {
            $resiStatus = 30000;
        } elseif (! in_array($this->input['residential_status'], ['Mortgage', 'Own Outright'])) {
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

    private function getMaxLendOverLVR()
    {
        if ($this->input['asset_type'] == 'Motor Vehicle') {
            return 50000;
        } elseif (in_array($this->input['sub_asset_type'], ['Camper Trailer', 'Caravan'])) {
            return 30000;
        } elseif ($this->input['sub_asset_type'] == 'Motorbike - Road Registered') {
            return 20000;
        }

        return 125000;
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
