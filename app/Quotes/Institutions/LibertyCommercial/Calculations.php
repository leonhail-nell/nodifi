<?php

namespace App\Quotes\Institutions\LibertyCommercial;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use Illuminate\Support\Facades\DB;

class Calculations
{
    protected $inputs;

    protected $constants;

    protected $tiers;

    public function __construct($inputs, $constants)
    {
        $this->inputs = $inputs;
        $this->constants = $constants;
        $this->tiers = [
            'AAA' => 0,
            'AA' => 0,
            'A (homeowner)' => 0,
            'A (renter)' => 0,
            'B (homeowner)' => 0,
            'B (renter)' => 0,
            'C (homeowner)' => 0,
            'C (renter)' => 0,
            'AA (Startup)' => 0,
            'A (Startup)' => 0,
        ];

        // dd($this->inputs);
    }

    public function isSelfDec()
    {
        return $this->inputs['business_income_verification_method'] == 'Self Declaration';
    }

    public function isHomeOwner()
    {
        return in_array($this->inputs['residential_status'], ['Mortgage', 'Own Outright']) || $this->inputs['property_owner'] == 'Yes';
    }

    public function isRenter()
    {
        return $this->inputs['residential_status'] == 'Renter Agent' || $this->inputs['residential_status'] == 'Renter Private';
    }

    public function isPropertyOwner()
    {
        return $this->inputs['property_owner'] == 'Yes';
    }

    public function getEQFee()
    {
        $tier = $this->getTier();
        $amountRequired = $this->inputs['amount_required'];

        if (($tier == 'A (homeowner)' || $tier == 'A (renter)')) {
            return $amountRequired * .01;
        }

        if (($tier == 'B (homeowner)' || $tier == 'B (renter)')) {
            return $amountRequired * .03;
        }

        if (($tier == 'C (homeowner)' || $tier == 'C (renter)')) {
            return $amountRequired * .08;
        }

        return 0;
    }

    public function getTotalActualLenderFees()
    {
        return $this->getEQFee() + $this->constants['lender_establishment_fee'] + $this->constants['ppsr'];
    }

    public function getMaximumBrokerFee()
    {
        return min(($this->getNafExBrokerFees() * 0.1), 1950);
    }

    public function getRequestedBrokerFee()
    {
        return $this->inputs['requested_broker_fee'];
    }

    public function getActualBrokerFee()
    {
        return min($this->getMaximumBrokerFee(), $this->getRequestedBrokerFee());
    }

    public function getAssetAge()
    {
        return $this->constants['vehicle_age'];
    }

    public function getMaxAgeEOT()
    {
        return $this->constants['max_age_eot'];
    }

    public function getRequestedAgeEOT()
    {
        $termYears = ($this->inputs['term_requested'] / 12);

        return $this->constants['vehicle_age'] + $termYears;
    }

    public function getAdjustedAcceptableAgeTerm()
    {
        if ($this->getRequestedAgeEOT() <= $this->getMaxAgeEOT()) {
            return $this->inputs['term_requested'];
        } else {
            $termYears = ($this->inputs['term_requested'] / 12);

            return ($termYears - ($this->getRequestedAgeEOT() - $this->getMaxAgeEOT())) * 12;
        }
    }

    public function getMaxAllowableTerm()
    {
        $tier = $this->getTier();

        return ($tier == 'B (homeowner)' || $tier == 'B (renter)' || $tier == 'C (homeowner)' || $tier == 'C (renter)') ? 60 : 84;
    }

    public function getActualTerm()
    {
        return min($this->getAdjustedAcceptableAgeTerm(), $this->getMaxAllowableTerm());
    }

    public function getRetailGlassesValue()
    {
        if ($this->inputs['vehicle_condition'] == 'New') {
            return $this->inputs['dealer_retail'] ?: 0;
        } elseif ($this->inputs['vehicle_condition'] == 'Used' && $this->getAssetAge() < 11) {
            return $this->inputs['retail_value'] ?: 0;
        }

        return $this->inputs['trade_value'] ?: 0;
    }

    public function getLtvOffRetail()
    {
        $naf = $this->getNaf();
        $retail = $this->getRetailGlassesValue();

        return ($retail < 1000 && ! empty($retail)) ? ($naf / $retail) : 0;
    }

    public function getLtvApplicable()
    {
        return $this->getLtvOffRetail() * 100;
    }

    public function getLtvAddOn()
    {
        $tier = $this->getTier();
        $ltvOffRetail = $this->getLtvOffRetail();

        if ($tier != 'AAA') {
            return 0;
        } else {
            if ($ltvOffRetail > 1.2) {
                return ($this->inputs['vehicle_condition'] == 'New') ? 0.6 : 0.5;
            } else {
                return 0;
            }
        }
    }

    public function getMaxAllowableLtv()
    {
        $rateChart = $this->rateChart();

        return (! empty($rateChart)) ? $rateChart->max_ltv : 0;
    }

    public function getMaxAllowableNaf()
    {
        $maxNafIncFeeChart = $this->maxNafIncFeeOversChart();

        return (! empty($maxNafIncFeeChart)) ? $maxNafIncFeeChart->loan_size : 0;
    }

    public function getBaseRate()
    {
        $rateChart = $this->rateChart();

        return (! empty($rateChart)) ? ($rateChart->rate + $this->getLtvAddOn() - $this->getElectricVehicleDiscount()) : 0;
    }

    public function getOversRate()
    {
        $age = $this->getAdjustedAcceptableAgeTerm();
        $oversChart = $this->maxNafIncFeeOversChart($age);

        return (! empty($oversChart)) ? $oversChart->rate : 0;
    }

    public function getMaximumRate()
    {
        $baseRate = $this->getBaseRate();
        $tier = $this->getTier();

        return in_array($tier, [
            'AAA',
            'AA',
            'AA (Startup)',
        ]) ? ($baseRate + $this->constants['maximumRateAddons']['A tiers']) : ($baseRate + $this->constants['maximumRateAddons']['Non A tiers']);
    }

    public function getRequestedRate()
    {
        return $this->inputs['requested_writing_rate'];
    }

    public function getWritingRate()
    {
        $requestedRate = $this->getRequestedRate();
        $baseRate = $this->getBaseRate();
        $maxRate = $this->getMaximumRate();

        if ($requestedRate > $maxRate) {
            return $maxRate;
        } elseif ($requestedRate < $baseRate) {
            return $baseRate;
        } else {
            return $requestedRate;
        }
    }

    public function getCommission()
    {
        return $this->getWritingRate() - $this->getBaseRate();
    }

    public function getRequestedResidual()
    {
        return $this->inputs['balloon_requested'];
    }

    public function productCanHaveBaloon()
    {
        $tier = $this->getTier();
        $actualTerm = $this->getActualTerm();
        $ageEot = $this->getRequestedAgeEOT();

        if ($tier == 'AAA' || $tier == 'AA' || $tier == 'AA (Startup)') {
            if ($ageEot <= 8 && $actualTerm <= 60 && $actualTerm >= 36) {
                return 'Yes';
            } else {
                return 'No';
            }
        } else {
            return 'No';
        }
    }

    public function getResidualAllowedPercentage()
    {
        $productCanHaveBalloon = $this->productCanHaveBaloon();
        $actualTerm = $this->getActualTerm();

        if ($productCanHaveBalloon == 'Yes') {
            if ($actualTerm == 60) {
                return 0.35;
            } elseif ($actualTerm == 48) {
                return 0.40;
            } elseif ($actualTerm == 36) {
                return 0.50;
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }

    public function getMaxAllowableResidual()
    {
        $residualAllowedPercentage = $this->getResidualAllowedPercentage();

        return data_get($this->inputs, 'amount_required') * $residualAllowedPercentage;
    }

    public function getResidualAmount()
    {
        return min($this->getMaxAllowableResidual(), $this->getRequestedResidual());
    }

    public function getNafBeforeFees()
    {
        return $this->inputs['amount_required'];
    }

    public function getNafExBrokerFees()
    {
        return $this->getNafBeforeFees() + $this->getTotalActualLenderFees();
    }

    public function getNaf()
    {
        return $this->getNafBeforeFees() + $this->getTotalActualLenderFees() + $this->getActualBrokerFee();
    }

    public function getDeposit()
    {
        $vehiclePurchasePrice = $this->inputs['vehicle_purchase_price'];

        $sum = ($this->inputs['deposit'] + $this->inputs['trade_in_amount'] + $this->inputs['payout_amount']);

        if (empty($sum) || empty($vehiclePurchasePrice)) {
            return 0;
        }

        return ($sum / $vehiclePurchasePrice) * 100;
    }

    public function getMonthlyPayment($rate)
    {
        $nper = $this->getActualTerm();
        $pv = $this->getNaf();
        $fv = empty($this->getResidualAmount()) ? 0 : $this->getResidualAmount();

        return round((CommonHelper::pmt($rate / 12, $nper, $pv, $fv, $this->getPaymentTerms()) + $this->constants['monthly_account_fee']), 2);
    }

    public function getPaymentTerms()
    {
        return ($this->inputs['payment_terms'] == 'In Arrears') ? 0 : 1;
    }

    public function getCommisionIncGST($type)
    {
        $naf = $this->getNaf();
        $commission = ($this->getCommission() / 100);
        $overRate = $this->getOversRate() / 100;
        $baseRate = $this->getBaseRate();
        $maximumRate = $this->getMaximumRate();

        switch ($type) {
            case 'actual':
                if (InputHelper::checkInputValue($this->inputs, 'requested_writing_rate')) {
                    return (($naf * $commission) * $overRate) * 1.1;
                }

                return $this->getAsPercentageA()['brokerage_gst'] * 1.1;

            case 'base':
                return 0;

            case 'max':
                return (((($maximumRate - $baseRate) / 100) * $naf) * $overRate) * 1.1;

            default:
                return 0;
        }
    }

    public function getRates()
    {
        return [
            'actual' => [
                'base-rate' => (float) $this->getBaseRate(),
                'customer-rate' => (float) $this->getActualWritingRate(),
            ],
            'base' => [
                'base-rate' => (float) $this->getBaseRate(),
                'customer-rate' => (float) $this->getBaseRate(),
            ],
            'max' => [
                'base-rate' => (float) $this->getBaseRate(),
                'customer-rate' => (float) $this->getMaximumRate(),
            ],
        ];
    }

    public function tierCalc()
    {
        $abn = $this->inputs['abn_registered_term'];
        $gst = $this->inputs['gst_registered_term'];
        $creditScore = $this->inputs['credit_score_range'];

        $this->tiers['AAA'] = 0;

        if ($creditScore >= 750 && $abn >= 3 && $gst >= 3 && $this->hasNoInfringements()) {
            $this->tiers['AAA'] = $this->isHomeOwner() ? 1 : 0;
        }

        $this->tiers['AA'] = 0;

        if ($this->isHomeOwner() && $abn >= 1 && $gst >= 1 && $this->hasNoInfringements() && $this->tiers['AAA'] < 1) {
            $this->tiers['AA'] = ($creditScore >= 600 || $creditScore == 0) ? 2 : 0;
        }

        $this->tiers['A (homeowner)'] = 0;

        if ($this->isHomeOwner() && $abn >= 1 && $this->tiers['AAA'] < 1 && $this->tiers['AA'] < 1) {
            $this->tiers['A (homeowner)'] = ($creditScore >= 500 || $creditScore == 0) ? 3 : 0;
        }

        $this->tiers['A (renter)'] = 0;

        if ($this->isRenter() && $abn >= 2 && $gst >= 2 && $this->hasNoInfringements() && ! $this->isPropertyOwner()) {
            $this->tiers['A (renter)'] = ($creditScore >= 600 || $creditScore == 0) ? 4 : 0;
        }

        $this->tiers['B (homeowner)'] = 0;

        if ($this->isHomeOwner() && $abn >= 2 && $this->tiers['AAA'] < 1 && $this->tiers['AA'] < 1 && $this->tiers['A (homeowner)'] < 1) {
            $this->tiers['B (homeowner)'] = ($creditScore >= 400 || $creditScore == 0) ? 5 : 0;
        }

        $this->tiers['B (renter)'] = 0;

        if ($this->isRenter() && $abn >= 2 && $this->tiers['A (renter)'] < 1 && ! $this->isPropertyOwner()) {
            $this->tiers['B (renter)'] = ($creditScore >= 500 || $creditScore == 0) ? 6 : 0;
        }

        $this->tiers['C (homeowner)'] = 0;

        if ($this->isHomeOwner() && $abn >= 1 && $this->tiers['AAA'] < 1 && $this->tiers['AA'] < 1 && $this->tiers['A (homeowner)'] < 1 && $this->tiers['B (homeowner)'] < 1) {
            $this->tiers['C (homeowner)'] = ($creditScore >= 400 || $creditScore == 0) ? 7 : 0;
        }

        $this->tiers['C (renter)'] = 0;

        if ($this->isRenter() && $abn >= 1 && $this->tiers['A (renter)'] < 1 && $this->tiers['B (renter)'] < 1 && ! $this->isPropertyOwner()) {
            $this->tiers['C (renter)'] = ($creditScore >= 400 || $creditScore == 0) ? 8 : 0;
        }

        $this->tiers['AA (Startup)'] = 0;

        if ($this->isHomeOwner() && $abn < 1 && $gst > 0 && $this->hasNoInfringements()) {
            $this->tiers['AA (Startup)'] = ($creditScore >= 600) ? 9 : 0;
        }

        $this->tiers['A (Startup)'] = 0;

        if ($this->isHomeOwner() && $abn < 1 && $this->tiers['AA (Startup)'] < 1 && $this->hasNoInfringements()) {
            $this->tiers['A (Startup)'] = ($creditScore >= 500 || $creditScore == 0) ? 10 : 0;
        }

        // dd($this->tiers);
    }

    public function getTier()
    {
        $this->tierCalc();
        array_multisort($this->tiers, SORT_DESC, SORT_NUMERIC);

        return (current($this->tiers) != 0) ? key($this->tiers) : null;
    }

    public function getRateColumn()
    {
        $assetAge = $this->getAssetAge();

        if ($this->inputs['vehicle_condition'] == 'New') {
            return 'NEW';
        } elseif ($assetAge <= 4) {
            return 'Used 0-4';
        } elseif ($assetAge >= 5 && $assetAge <= 9) {
            return 'Used 5-9';
        } elseif ($assetAge >= 10) {
            return 'Used 10+';
        } else {
            return '0';
        }
    }

    public function rateChart()
    {
        $tier = $this->getTier();
        $age = $this->getRateColumn();

        return DB::connection('quotes')->table('liberty_commercial_base_rates')
            ->where('tier', $tier)
            ->where('age', $age)
            ->first();
    }

    public function maxNafIncFeeOversChart($age = null)
    {
        $tier = $this->getTier();
        $age = min($age, 60);

        if (blank($age)) {
            return DB::connection('quotes')->table('liberty_commercial_max_naf_fees')
                ->where('tier', $tier)
                ->first();
        } else {
            return DB::connection('quotes')->table('liberty_commercial_max_naf_fees')
                ->where('tier', $tier)
                ->where('age', $age.' months')
                ->first();
        }
    }

    public function hasNoInfringements(): bool
    {
        return $this->inputs['credit_history'] === 'No Infringements';
    }

    private function getElectricVehicleDiscount()
    {
        return (data_get($this->inputs, 'electric_vehicle') !== 'No') ? .25 : 0;
    }

    private function getActualWritingRate()
    {
        return (InputHelper::checkInputValue($this->inputs, 'requested_writing_rate'))
            ? $this->getWritingRate() : $this->getAsPercentageB()['customer_rate'];
    }

    private function getAsPercentageA()
    {
        $variables = [];
        $nafBeforeFees = $this->getNafBeforeFees();
        $naf = $this->getNaf();

        $variables['max_brokerage'] = $this->getMaxBrokerage();

        $variables['requested'] = (InputHelper::checkInputValue($this->inputs, 'brokerage_amount')) ? $this->inputs['brokerage_amount'] / $naf : 0;

        $variables['actual'] = min($variables['max_brokerage'], $variables['requested'] * 100);

        $variables['brokerage_gst'] = ($variables['actual'] / 100) * $naf;

        $variables['tier_adjusted_requested'] = ($variables['brokerage_gst'] / $naf / ($this->getOversRate() / 100)) * 100;

        return $variables;
    }

    private function getMaxBrokerage()
    {
        return (in_array($this->getTier(), ['AAA', 'AA']))
            ? (0.06 * $this->getOversRate()) : (0.1 * $this->getOversRate());
    }

    private function getAsPercentageB()
    {
        $variables = [];
        $nafBeforeFees = $this->getNafBeforeFees();

        $variables['lender_rate'] = $this->getBaseRate();

        $variables['customer_rate'] = $variables['lender_rate'] + $this->getAsPercentageA()['tier_adjusted_requested'];

        return $variables;
    }
}
