<?php

namespace App\Quotes\Institutions\Angle;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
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

    public function isSelfDec()
    {
        return ($this->inputs['business_income_verification_method'] == 'Self Declaration') ? 'Yes' : 'No';
    }

    public function getTotalActualLenderFees()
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
        if (in_array($this->getAssetCategory(), [
            'Secondary (Property Owner)',
            'Secondary (Non Property Owner)',
            'Tertiary (Property Owner)',
            'Tertiary (Non Property Owner)',
        ])) {
            return 10;
        } elseif ($this->inputs['abn_registered_term'] < 2 && $this->inputs['abn_registered_term'] > 0) {
            return 15;
        }

        return 20;
    }

    public function getRequestedAgeEOT()
    {
        $termYears = $this->inputs['term_requested'] / 12;

        return $this->constants['vehicle_age'] + $termYears;
    }

    public function getAdjustedAcceptableAgeTerm()
    {
        if ($this->getRequestedAgeEOT() <= $this->getMaxAgeEOT()) {
            $ageTerm = $this->inputs['term_requested'];
        } else {
            $termYears = $this->inputs['term_requested'] / 12;
            $ageTerm = ($termYears - ($this->getRequestedAgeEOT() - $this->getMaxAgeEOT())) * 12;
        }

        $maxRange = ($this->inputs['vendor_type'] == 'Refinance') ? 12 : 36;

        return max(min($ageTerm, 84), $maxRange);
    }

    public function getAdjustedAgeEOT()
    {
        return $this->constants['vehicle_age'] + ($this->getAdjustedAcceptableAgeTerm() / 12);
    }

    public function getMaxAgeBasedOnAsset()
    {
        if ($this->getResidenceDetailed() == 'Mortgage' && $this->inputs['asset_type'] == 'Motor Vehicle') {
            return 84;
        }

        if ($this->getAssetCategory() == 'MV & Primary (Property Owner)') {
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
        if ($this->constants['vehicle_age'] < 6) {
            return 'Yes';
        }

        return 'No';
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
        return $this->getNafBeforeFees() + $this->getActualBrokerFee();
    }

    public function getDepositPercent()
    {
        return ($this->inputs['vehicle_purchase_price'] != 0) ? ($this->inputs['deposit'] + $this->inputs['trade_in_amount'] - $this->inputs['payout_amount']) / $this->inputs['vehicle_purchase_price'] : 0;
    }

    public function getResidenceDetailed()
    {
        $residentialStatus = $this->inputs['residential_status'];

        if (in_array($residentialStatus, ['Own Outright', 'Mortgage']) || $this->inputs['property_owner'] == 'Yes') {
            return 'Mortgage';
        } elseif (strpos($residentialStatus, 'Renter') !== false) {
            return 'Renter';
        } else {
            return 'Boarder';
        }
    }

    public function isMotorbike()
    {
        return ($this->inputs['sub_asset_type'] == 'Motorbike - Road Registered' || $this->inputs['sub_asset_type'] == 'Trail Bike - Unregistered') ? 2 : 0;
    }

    public function isCaravan()
    {
        return ($this->inputs['sub_asset_type'] == 'Caravan' || $this->inputs['sub_asset_type'] == 'Camper Trailer' || $this->inputs['sub_asset_type'] == 'Motorhome') ? 3 : 0;
    }

    public function isMarine()
    {
        return ($this->inputs['sub_asset_type'] == 'Boat - Trailered' || $this->inputs['sub_asset_type'] == 'Boat - Moared' || $this->inputs['sub_asset_type'] == 'Jetski') ? 4 : 0;
    }

    public function getAssetCategory()
    {
        if ($this->inputs['sub_asset_type'] == 'Prime Mover') {
            return null;
        }

        $propertyType = ($this->getResidenceDetailed() == 'Mortgage')
            ? '(Property Owner)'
            : '(Non Property Owner)';

        if (in_array($this->inputs['asset_type'], ['Motor Vehicle', 'Heavy Vehicles', 'Agricultural Machinery', 'Yellow Goods'])
            || in_array($this->inputs['sub_asset_type'], ['Material Handling - Fork Lifts, Scissor Lifts, etc', 'Caravan', 'Camper Trailer'])
        ) {
            return 'MV & Primary '.$propertyType;
        } elseif (in_array($this->inputs['sub_asset_type'], ['Industrial Plant - Lathes, Presses, etc', 'Medical Equipment'])) {
            return 'Secondary '.$propertyType;
        } elseif (in_array($this->inputs['sub_asset_type'], ['Office Equipment - Copiers, Printers, etc', 'Other - Not Listed', 'Computer Hardware', 'Solar Equipment', 'POS Systems'])) {
            return 'Tertiary '.$propertyType;
        }

        return null;
    }

    public function getEligibilityCategory()
    {
        return (strpos('MV & Primary', $this->getAssetCategory()) !== false) ? 'MV & Primary' : $this->getAssetCategory();
    }

    public function getRateColumn()
    {
        $abnTerm = $this->inputs['abn_registered_term'];
        $gstTerm = $this->inputs['gst_registered_term'];

        if ($this->isBirthdaySpecial() && $this->getAssetCategory() == 'MV & Primary (Property Owner)') {
            return 'Birthday Special';
        } elseif ($this->isAPlusEligible()) {
            return 'A+ Rate';
        } elseif (($abnTerm < 2 && $abnTerm > 0) || ($abnTerm >= 2 && $gstTerm < 1)) {
            return 'ABN < 2 - EOT 15';
        } elseif ($this->getAdjustedAgeEOT() <= 10) {
            return 'ABN >2 - EOT 10';
        } elseif ($this->getAdjustedAgeEOT() <= 15) {
            return 'ABN >2 - EOT 15';
        }

        return 'ABN >2 - EOT 20';
    }

    public function isBikeBoatPrimeMover()
    {
        return ($this->isMotorbike() > 0 || $this->isMarine() > 0 || $this->inputs['sub_asset_type'] == 'Prime Mover') ? 'Yes' : 'No';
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
        return ($this->inputs['abn_registered_term'] != 0 && $this->inputs['abn_registered_term'] < 2) ? 'Yes' : 'No';
    }

    public function getBaseRate()
    {
        $assetCategory = $this->getAssetCategory();
        $age = $this->getRateColumn();

        $result = DB::connection('quotes')->table('angle_base_rates')
            ->where('asset_category', $assetCategory)
            ->where('age', $age)
            ->first();

        if (! empty($result)) {
            return $result->rate + $this->getRateLoadings();
        }

        return 0;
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
            if ($this->inputs['requested_writing_rate'] >= $rate) {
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
            if (! InputHelper::checkInputValue($this->inputs, 'requested_writing_rate')) {
                return $this->getAsPercentage()['payment'] + $this->constants['monthly_account_fee'];
            }
        }

        return round((CommonHelper::pmt($rate / 12, $nper, $pv, $fv, $this->getPaymentTerms()) + $this->constants['monthly_account_fee']), 2);
    }

    public function getCommisionIncGST($rates, $type)
    {
        $brokerageLoadings = $this->getBrokerageLoading();

        switch ($type) {
            case 'actual':
                return (InputHelper::checkInputValue($this->inputs, 'requested_writing_rate'))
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
                'customer-rate' => (float) (InputHelper::checkInputValue($this->inputs, 'requested_writing_rate')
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

    public function getRateLoadings()
    {
        $rate = 0;

        // Non property owner Secondary
        if ($this->getAssetCategory() == 'Secondary (Property Owner)' && $this->getResidenceDetailed() != 'Mortgage') {
            $rate += 0.5;
        }

        // Non property owner Tertiary
        if ($this->getAssetCategory() == 'Tertiary (Property Owner)' && $this->getResidenceDetailed() != 'Mortgage') {
            $rate += 1;
        }

        return $rate;
    }

    // A+ Eligibility
    public function isAPlusEligible()
    {
        return ($this->getResidenceDetailed() === 'Mortgage'
            && $this->inputs['abn_registered_term'] >= 4
            && $this->inputs['gst_registered_term'] >= 2
            && $this->getRequestedAgeEOT() <= 10
            && $this->inputs['credit_score_range'] >= 600
            && $this->inputs['employment_type'] != 'Self Employed - Sole Trader') && (in_array($this->getAssetCategory(), ['MV & Primary (Property Owner)', 'Secondary (Property Owner)']));
    }

    // Birthday Special
    public function isBirthdaySpecial()
    {
        return $this->getResidenceDetailed() === 'Mortgage'
            && $this->inputs['abn_registered_term'] >= 8
            && $this->inputs['gst_registered_term'] >= 4
            && $this->constants['vehicle_age'] <= 3
            && $this->inputs['credit_score_range'] >= 600
            && $this->inputs['employment_type'] != 'Self Employed - Sole Trader';
    }

    public function getMaxLend()
    {
        $maxLend = [];

        // Max Lend Asset
        if (in_array($this->getAssetCategory(), ['Tertiary (Property Owner)', 'Tertiary (Non Property Owner)'])) {
            $maxLend['Max Lend Asset'] = 50000;
        } else {
            if ($this->inputs['business_income_verification_method'] == 'Self Declaration') {
                if ($this->inputs['gst_registered_term'] < 1) {
                    $maxLend['Max Lend Asset'] = 100000;
                } else {
                    $maxLend['Max Lend Asset'] = ($this->inputs['asset_type'] == 'Motor Vehicle') ? 150000 : 250000;
                }
            } else {
                $maxLend['Max Lend Asset'] = 2000000;
            }
        }

        // Max Lend Credit Score
        if ($this->inputs['credit_score_range'] >= 650) {
            $maxLend['Max Lend Credit Score'] = 2000000;
        } elseif ($this->inputs['credit_score_range'] >= 550) {
            $maxLend['Max Lend Credit Score'] = 250000;
        } else {
            $maxLend['Max Lend Credit Score'] = 150000;
        }

        // Max Lend Property Ownership
        if ($this->inputs['business_income_verification_method'] == 'Self Declaration') {
            $maxLend['Max Lend Property Ownership'] = ($this->getResidenceDetailed() != 'Mortgage') ? 100000 : 250000;
        } else {
            $maxLend['Max Lend Property Ownership'] = 2000000;
        }

        return min($maxLend);
    }

    private function getAsPercentageOrDollar()
    {
        $variables = [];

        $variables['max_brokerage'] = 8;

        $variables['requested'] = ((InputHelper::checkInputValue($this->inputs, 'brokerage_amount')) ? $this->inputs['brokerage_amount'] / $this->getNafBeforeFees() : 0) * 100;

        $variables['adjusted_requested'] = $this->getAdjustedRequested($variables['requested']);

        $variables['actual'] = min($variables['max_brokerage'], $variables['adjusted_requested']);

        $variables['brokerage'] = $variables['actual'] / 100 * $this->getNafBeforeFees();

        return $variables;
    }

    private function getAdjustedRequested($requested)
    {
        if ($requested > 8) {
            return 8;
        }

        for ($i = 7; $i > 0; $i--) {
            if (round($requested, 2) >= $i) {
                return $i;
            }
        }

        if ($requested < 1) {
            return 0;
        }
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
