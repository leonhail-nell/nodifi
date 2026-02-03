<?php

namespace App\Quotes\Institutions\WisrAuto;

use App\Enums\Quote\AssetTypeLeisure;
use App\Enums\Quote\ElectricVehicle;
use App\Quotes\Data\Input;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Institutions\WisrAuto\Enums\AgeRange;
use App\Quotes\Institutions\WisrAuto\Enums\CategoryType;
use App\Quotes\Institutions\WisrAuto\Enums\CreditScoreRange;
use App\Quotes\Models\Rates\WisrAutoBaseRate;

class Calculations implements Definitions
{
    public $total_actual_fee;

    public $actual_term;

    public $residual_amount;

    public $actual_broker_fee;

    public $naf;

    public $earn_rates;

    public $base_rate;

    protected $inputs;

    protected $vehicle_age;

    protected $lender_fee;

    protected $max_earn_rate;

    protected $rates;

    protected $writing_rate;

    protected $max_lend;

    protected $payment_terms;

    public function __construct(protected Input $input)
    {
        $this->payment_terms = $this->getPaymentTerms();
        $this->vehicle_age = $this->input->securityAge();
        $this->lender_fee = $this->getLenderFee();
        $this->total_actual_fee = $this->getTotalActualFees();
        $this->residual_amount = $this->getActualResidualAmount();
        $this->actual_term = $this->getActualTerm();
        $this->actual_broker_fee = $this->getActualBrokerFee();
        $this->naf = $this->getNAF();
        $this->earn_rates = $this->getEarnRates(); // column D
        $this->max_earn_rate = $this->getMaxEarnRate();
        $this->rates = $this->getRates(); // column C
        $this->writing_rate = $this->getWritingRate();
        $this->base_rate = $this->getBaseRate();
    }

    public function getPrivateSaleFee()
    {
        return ($this->input['vendor_type'] == 'Dealer') ? 0 : 50;
    }

    public function getLenderFee()
    {
        if ($this->input['amount_required'] < 30000) {
            return 560;
        }

        if ($this->input['amount_required'] < 60000) {
            return 670;
        }

        return 780;
    }

    public function getTotalActualFees()
    {
        return (float) $this->getPrivateSaleFee() +
        (float) $this->getLenderFee() +
        (float) static::PPSR;
    }

    public function getInitialAcceptableTerm()
    {
        if ($this->input['term_requested'] == 84) {
            return 84;
        } elseif ($this->input['term_requested'] >= 60) {
            return 60;
        }

        return 36;
    }

    public function getInitialAllowableTermAge(): int
    {
        return match (true) {
            $this->vehicle_age <= 13 => 84,
            $this->vehicle_age <= 15 => 60,
            $this->vehicle_age <= 17 => 36,
            default => 0,
        };
    }

    public function getActualTerm()
    {
        return min($this->getInitialAcceptableTerm(), $this->getInitialAllowableTermAge());
    }

    public function getMaximumBrokerFee(): float
    {
        return match (true) {
            $this->input->amountRequired >= 50_000 => self::MAXIMUM_BROKER_FEE_UNDER_50K,
            $this->input->amountRequired >= 20_000 => self::MAXIMUM_BROKER_FEE_UNDER_20K,
            default => 990,
        };
    }

    public function getActualBrokerFee()
    {
        return min($this->getMaximumBrokerFee(), $this->input['requested_broker_fee']);
    }

    public function getActualResidualAmount()
    {
        return min(static::MAX_ALLOWABLE_RESIDUAL, $this->input['balloon_requested']);
    }

    public function getNAF()
    {
        $rate = (float) $this->input['amount_required'] + (float) $this->total_actual_fee + (float) $this->actual_broker_fee;

        return $rate;
    }

    public function getLTVofRRP()
    {
        // added checking if dealer retail value is set (nvic fills this)
        $this->input['dealer_retail'] = isset($this->input['dealer_retail']) ? $this->input['dealer_retail'] : 0;

        if ($this->input['dealer_retail'] < 1000) {
            return 0;
        } else {
            $rate = ($this->naf / $this->input['dealer_retail']) * 100;

            return number_format((float) $rate, 2, '.', '');
        }
    }

    public function getLTVofRetail()
    {
        if ($this->input['retail_value'] < 1000) {
            return 0;
        } else {
            $rate = ($this->naf / $this->input['retail_value']) * 100;

            return number_format((float) $rate, 2, '.', '');
        }
    }

    public function getLTVApplicable()
    {
        if ($this->input['vehicle_condition'] == 'New') {
            return $this->getLTVofRRP();
        } else {
            return $this->getLTVofRetail();
        }
    }

    public function getMaxAllowableLTV(): float
    {
        return min([
            $this->ltvBasedCreditScore(),
            $this->ltvBasedAgeAsset(),
            $this->ltvBasedLoanAmount(),
            $this->ltvBasedMotorbike(),
        ]);
    }

    public function getMaxEarnRate()
    {
        $rateRow = WisrAutoBaseRate::where([
            'category' => CategoryType::fromResidentialSituation($this->input->residentialStatus),
            'credit_score' => $this->creditScoreRange(),
            'age' => AgeRange::fromVehicleAge($this->input->securityAge()),
        ])->first();

        return data_get($rateRow, 'rate') ?: 0;
    }

    public function getEarnRates()
    {
        $broker_loading_rates = $this->getBrokerageLoadingRates();
        $earn_rates = [];
        $naf_before_fees = $this->input['amount_required'];

        foreach ($broker_loading_rates as $index => $value) {
            $rate = ($naf_before_fees * $value) / 100;
            $earn_rates[] = number_format((float) $rate, 2, '.', '');
        }

        return $earn_rates;
    }

    public function getMergedRates()
    {
        $arr = [];
        $rates = $this->getRates();
        $earn = $this->getEarnRates();
        $x = 0;

        foreach ($rates as $key => $value) {
            $arr[] = ['rate' => $rates[$key], 'earn' => $earn[$x]];
            $x++;
        }

        return $arr;
    }

    public function getRates()
    {
        $rate = $this->max_earn_rate;
        $arr = [$rate];

        for ($i = 0; $i < 8; $i++) {
            $rate = $rate - 0.25;
            array_push($arr, $rate);
        }

        return array_reverse($arr);
    }

    public function getBaseRate()
    {
        return (! $this->input->isAssetBroker()) ? $this->writing_rate : $this->getCardedRate() - 2;
    }

    public function getWritingRate()
    {
        return $this->getRequestedRate();
    }

    public function getMaxBrokerageIncGST()
    {
        return $this->input['amount_required'] * self::MAX_BROKERAGE_PERCENTAGE;
    }

    public function getActualBrokerageInc()
    {
        return $this->getMaxBrokerageIncGST() * $this->getCommissionRate();
    }

    public function getCardedRate()
    {
        return $this->max_earn_rate + $this->getRateLoadings();
    }

    public function getDiscountApplied(): float
    {
        if (! $this->input->isAssetBroker()) {
            return self::NON_ASSET_BROKER_DISCOUNT_RATE;
        }

        return match (true) {
            $this->input->customerDiscountRate > 1.75 => self::NON_ASSET_BROKER_DISCOUNT_RATE_MAX,
            $this->input->customerDiscountRate > 1.5 => self::NON_ASSET_BROKER_DISCOUNT_RATE_VERY_HIGH,
            $this->input->customerDiscountRate > 1.25 => self::NON_ASSET_BROKER_DISCOUNT_RATE_HIGH,
            $this->input->customerDiscountRate > 1 => self::NON_ASSET_BROKER_DISCOUNT_RATE_MEDIUM_HIGH,
            $this->input->customerDiscountRate > 0.75 => self::NON_ASSET_BROKER_DISCOUNT_RATE_STANDARD,
            $this->input->customerDiscountRate > 0.5 => self::NON_ASSET_BROKER_DISCOUNT_RATE_LOW,
            $this->input->customerDiscountRate > 0.25 => self::NON_ASSET_BROKER_DISCOUNT_RATE_MIN,
            $this->input->customerDiscountRate > 0.0 => self::NON_ASSET_BROKER_DISCOUNT_RATE_DEFAULT,
            default => 0.0,
        };
    }

    public function getCommissionRate()
    {
        return (100 - (($this->getDiscountApplied() / 2) * 100)) / 100;
    }

    public function getRateLoadings(): float
    {
        return array_sum([
            $this->electricVehicleDiscount(),
            $this->sevenYearTermLoading(),
            $this->caravanDiscount(),
            $this->motorbikeAddOn(),
        ]);
    }

    public function getCustomerRate($category)
    {
        switch ($category) {
            case 'actual':
                return $this->writing_rate;

            case 'base':
                return (! $this->input->isAssetBroker()) ? $this->writing_rate : $this->getCardedRate() - 2;

            case 'max':
                return (! $this->input->isAssetBroker()) ? $this->writing_rate : $this->getCardedRate();

            default:
                return 0;
        }
    }

    public function getMonthlyPayment($rate)
    {
        $nper = $this->actual_term;
        $pv = $this->naf;
        $fv = ($this->residual_amount) ? $this->residual_amount : 0;
        $fee = static::MONTHLY_ACCOUNT_FEE;

        return CommonHelper::pmt($rate / 12, $nper, $pv, $fv, $this->payment_terms) + $fee;
    }

    public function getCommissionIncGST($category)
    {
        switch ($category) {
            case 'actual':
                return $this->getActualBrokerageInc();

            case 'base':
                return (! $this->input->isAssetBroker()) ? $this->getActualBrokerageInc() : 0;

            case 'max':
                return (! $this->input->isAssetBroker()) ? $this->getActualBrokerageInc() : $this->getMaxBrokerageIncGST();

            default:
                return 0;
        }
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    public function ageEOT()
    {
        return $this->vehicle_age + ($this->actual_term / 12);
    }

    public function getMaxLend()
    {
        if ($this->input->subAssetType === AssetTypeLeisure::MotorbikeRoadRegistered->value) {
            $category = CategoryType::fromResidentialSituation($this->input->residentialStatus);

            return match (true) {
                $category === CategoryType::BoarderLivingAtHome => self::MAXIMUM_LEND_BOARDER_LIVING_AT_HOME,
                $this->input->creditScoreRange < 450 => self::MAXIMUM_LEND_LESS_THAN_450_CREDIT_SCORE,
                $category === CategoryType::HomeOwner => self::MAXIMUM_LEND_HOMEOWNER,
                default => self::MAXIMUM_LEND_RENTER,
            };
        }

        return match (true) {
            $this->input->clientAge > 0 && $this->input->clientAge < 26 => self::MAXIMUM_LEND_CLIENT_AGE_LESS_THAN_26,
            $this->input->creditScoreRange > 640 => self::MAXIMUM_LEND_MORE_THAN_640_CREDIT_SCORE,
            $this->input->creditScoreRange < 449 => self::MAXIMUM_LEND_LESS_THAN_449_CREDIT_SCORE,
            default => self::MAXIMUM_LEND_NON_MOTORBIKE_DEFAULT,
        };
    }

    private function electricVehicleDiscount(): float
    {
        return in_array($this->input->electricVehicle, [
            ElectricVehicle::FullElectric->value,
            ElectricVehicle::PHEV->value,
        ]) ? self::RATE_DISCOUNT_ELECTRIC_VEHICLE : 0.0;
    }

    private function sevenYearTermLoading(): float
    {
        return $this->actual_term === 84 ? self::RATE_LOADING_SEVEN_YEAR_TERM : 0.0;
    }

    private function caravanDiscount(): float
    {
        return in_array($this->input->subAssetType, [
            AssetTypeLeisure::Caravan->value,
            AssetTypeLeisure::CamperTrailer->value,
        ]) ? self::RATE_DISCOUNT_CARAVAN : 0.0;
    }

    private function motorbikeAddOn(): float
    {
        return $this->input->subAssetType === AssetTypeLeisure::MotorbikeRoadRegistered->value ? self::RATE_LOADING_MOTORBIKE : 0.0;
    }

    private function ltvBasedCreditScore(): float
    {
        return match (true) {
            $this->input->creditScoreRange > 640 => self::MAXIMUM_LTV_MORE_THAN_640_CREDIT_SCORE,
            $this->input->creditScoreRange < 640 => self::MAXIMUM_LTV_LESS_THAN_640_CREDIT_SCORE,
            default => 0.0,
        };
    }

    private function ltvBasedAgeAsset(): float
    {
        $ageOfEOT = $this->ageEOT();

        return match (true) {
            $ageOfEOT < 12 => self::MAXIMUM_LTV_LESS_THAN_12_AGE_ASSET,
            $ageOfEOT >= 12 && $ageOfEOT <= 15 => self::MAXIMUM_LTV_LESS_THAN_15_AGE_ASSET,
            default => self::MAXIMUM_LTV_AGE_ASSET_DEFAULT,
        };
    }

    private function ltvBasedLoanAmount(): float
    {
        return ($this->input->amountRequired > 80_000)
            ? self::MAXIMUM_LTV_MORE_THAN_80000_LOAN_AMOUNT
            : self::MAXIMUM_LTV_LOAN_AMOUNT_DEFAULT;
    }

    private function ltvBasedMotorbike(): float
    {
        return ($this->input->subAssetType === AssetTypeLeisure::MotorbikeRoadRegistered->value)
            ? self::MAXIMUM_LTV_MOTORBIKE
            : self::MAXIMUM_LTV_NON_MOTORBIKE;
    }

    private function creditScoreRange(): ?CreditScoreRange
    {
        return $this->input->isPropertyOwner()
            ? CreditScoreRange::OverFourHundredFifty
            : CreditScoreRange::fromCreditScore($this->input->creditScoreRange);
    }

    private function getBrokerageLoadingRates()
    {
        return [0.00, 0.50, 1.00, 1.50, 2.00, 2.50, 3.00, 3.50, 4.00];
    }

    private function getRequestedRate()
    {
        return $this->getCardedRate() - ($this->input->isAssetBroker() ? $this->getDiscountApplied() : self::NON_ASSET_BROKER_DISCOUNT_RATE);
    }

    private function getPaymentTerms()
    {
        return CommonHelper::getPaymentTermsType($this->input['payment_terms']);
    }

    private function getComparisonRatePMT()
    {
        $pv = -30000 - $this->total_actual_fee;

        return CommonHelper::pmt($this->getCustomerRate('actual') / 12, 60, -$pv, 0, 0) + static::MONTHLY_ACCOUNT_FEE;
    }
}
