<?php

namespace App\Quotes\Institutions\AutopayConsumer;

use App\Quotes\Data\Input;
use App\Quotes\Enums\BrokerType;
use App\Quotes\Enums\EmploymentType;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\Autopay\Enums\CreditScoreRange;
use App\Quotes\Institutions\Autopay\Enums\LoanToValueRatio;
use App\Quotes\Institutions\Autopay\Enums\VehicleAgeRange;
use App\Quotes\Models\Rates\AutopayBaseRate;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class Calculations implements Definitions
{
    protected $actualBrokerFee;

    protected $brokerType;

    protected $naf;

    protected $actualTerm;

    protected $maxBrokerage;

    public function __construct(protected Input $input)
    {
        $this->actualBrokerFee = $this->getActualBrokerFee();
        $this->naf = $this->getNaf();
        $this->actualTerm = $this->getActualTerm();
        $this->maxBrokerage = $this->getMaxBrokerage();
        $this->brokerType = $this->input->isAssetBroker() ? BrokerType::AssetBroker : BrokerType::MortgageBroker;
    }

    public function getClientAge(): int
    {
        return (int) (InputHelper::getClientAge($this->input));
    }

    public function getVehicleAge(): float
    {
        return InputHelper::getVehicleAge($this->input);
    }

    public function getTotalActualFees()
    {
        return $this->actualBrokerFee + $this->lenderFee();
    }

    public function lenderFee()
    {
        if ($this->actualBrokerFee >= 550) {
            return 550;
        } elseif ($this->actualBrokerFee < 550 && $this->actualBrokerFee >= 350) {
            return $this->actualBrokerFee;
        }

        return 350;
    }

    public function getActualBrokerFee()
    {
        return min(static::MAXIMUM_BROKER_FEE, $this->input['requested_broker_fee']);
    }

    public function getNafBeforeFees()
    {
        return $this->input['amount_required'];
    }

    public function getNaf()
    {
        return $this->getTotalActualFees() + $this->getNafBeforeFees();
    }

    public function getMaxTerm()
    {
        $vehicleAge = $this->getVehicleAge();

        return match (true) {
            $vehicleAge <= 13 => 84,
            $vehicleAge <= 14 => 72,
            $vehicleAge <= 15 => 60,
            $vehicleAge <= 16 => 48,
            $vehicleAge <= 17 => 36,
            default => 0,
        };
    }

    public function getActualTerm()
    {
        return min(
            max(static::MINIMUM_TERM, $this->input['term_requested']),
            $this->getMaxTerm()
        );
    }

    public function getActualAgeEOT()
    {
        return $this->getVehicleAge() + ($this->actualTerm / 12);
    }

    public function getMaxLendBeforeAdjustment(): float
    {
        $maxLend = [
            'age' => $this->maxLendAge(),
            'creditScore' => $this->maxLendCreditScore(),
            'propOwner' => $this->maxLendPropertyOwner(),
            'ageVehicle' => $this->maxLendAgeVehicle(),
            'employment' => $this->maxLendEmploymentTerm(),
            'casuals' => $this->maxLendEmploymentType(),
        ];

        return min($maxLend);
    }

    public function getMaxLend()
    {
        return min($this->getMaxLendBeforeAdjustment(), $this->getMaxLendAdjustedCreditScore());
    }

    public function deposit(): float
    {
        if ($this->input->vehiclePurchasePrice === 0.0) {
            return self::DEPOSIT_PERCENTAGE;
        }

        return (($this->input->deposit + $this->input->tradeInAmount - $this->input->payoutAmount) / $this->input->vehiclePurchasePrice) * 100.0;
    }

    public function getRetailValue()
    {
        return ($this->input['vehicle_condition'] == 'New') ? $this->input['dealer_retail'] : $this->input['retail_value'];
    }

    public function getLtvOffRetail()
    {
        $retail = $this->getRetailValue();

        return ($retail < 1000) ? 0 : $this->naf / $retail;
    }

    public function getMaxBrokerage()
    {
        $maxBrokeragePecentage = $this->input->isAssetBroker()
            ? self::MAX_BROKERAGE_PERCENTAGE_ASSET_BROKER
            : self::MAX_BROKERAGE_PERCENTAGE_MORTGAGE_BROKER;

        return ($this->naf * $maxBrokeragePecentage) / 100;
    }

    public function getBrokerageWithDiscount()
    {
        return $this->maxBrokerage - $this->getDiscountBrokerageBy();
    }

    public function getMaxRate(): float
    {
        return $this->input->isAssetBroker()
            ? $this->getRate() + $this->rateLoadings() + static::MAXIMUM_RATE
            : $this->getRate() + $this->rateLoadings();
    }

    public function getBaseRate(): float
    {
        return $this->input->isAssetBroker()
            ? $this->getMaxRate() - static::MAXIMUM_RATE
            : $this->getMaxRate();
    }

    public function getMonthlyPayment($rate)
    {
        return round(CommonHelper::pmt($rate / 12, $this->actualTerm, $this->naf, $this->getActualResidualAmount(),
            CommonHelper::getPaymentTermsType($this->input['payment_terms'])) + static::MONTHLY_ACCOUNT_FEE, 2);
    }

    public function getWritingRateAfterDiscount()
    {
        return $this->getMaxRate() - $this->getDiscount();
    }

    public function getActualResidualAmount()
    {
        return min($this->getMaxAllowableResidual(), $this->input['balloon_requested']);
    }

    public function getDiscount(): float
    {
        if (! $this->input->isAssetBroker()) {
            return 0.0;
        }

        return Arr::first([
            2.0,
            1.6,
            1.2,
            0.8,
            0.4,
            0.0,
        ], fn ($value) => (float) $this->input['customer_discount_rate'] >= $value) ?: 0.0;
    }

    public function rateLoadings(): float
    {
        return array_sum([
            'Age of Vehicle' => ($this->getActualAgeEOT() > 15)
                ? self::RATE_LOADING_VEHICLE_AGE
                : 0.0,
            'Casual' => ($this->input->employmentType === EmploymentType::Casual->value)
                ? self::RATE_LOADING_CASUAL
                : 0.0,
            'Full Electric' => ($this->input['electric_vehicle'] === 'Full Electric')
                ? self::RATE_DISCOUNT_FULL_ELECTRIC
                : 0.0,
            'Private Sale' => ($this->input->vendorType?->isPrivateSale())
                ? self::RATE_LOADING_PRIVATE_SALE
                : 0.0,
        ]);
    }

    public function getRate(): float
    {
        return AutopayBaseRate::hasProperty($this->input->isPropertyOwner())
            ->forBrokerType($this->brokerType)
            ->where([
                'credit_score' => CreditScoreRange::fromCreditScore($this->input->creditScoreRange),
                'age' => VehicleAgeRange::fromVehicleConditionAndAge(
                    $this->input->vehicleCondition,
                    $this->getVehicleAge()
                ),
                'lvr' => LoanToValueRatio::fromLtvOffRetail(($this->getLtvOffRetail() * 100)),
            ])->value('rate') ?: 0.0;
    }

    public function getBalloonRow(): string
    {
        $vehicleAge = $this->getVehicleAge();

        return match (true) {
            $this->input['vehicle_condition'] === 'New' => 'New',
            $vehicleAge <= 3 => '0-3',
            $vehicleAge >= 8 => '8+',
            default => (string) $vehicleAge,
        };
    }

    public function maxAllowableLtv(): float
    {
        return match (true) {
            $this->getNafBeforeFees() < 100_000,
            $this->input->isPropertyOwner() => self::MAX_ALLOWABLE_LTV_UNDER_100K,
            default => self::MAX_ALLOWABLE_LTV_NON_PROPERTY_OWNER,
        };
    }

    private function getMaxLendAdjustedCreditScore(): float
    {
        if ($this->getMaxLendBeforeAdjustment() < 150000) {
            if ($this->input->creditScoreRange < 650) {
                return 75000;
            }

            return 100000;
        }

        return 150000;
    }

    private function maxLendAge(): float
    {
        return match (true) {
            $this->input->applicantAge() < 22 => self::MAXIMUM_LENDING_AMOUNT_AGE_UNDER_22,
            $this->input->applicantAge() < 26 => self::MAXIMUM_LENDING_AMOUNT_AGE_UNDER_26,
            default => self::MAXIMUM_LENDING_AMOUNT_AGE_DEFAULT,
        };
    }

    private function maxLendCreditScore(): float
    {
        return match (true) {
            $this->input->creditScoreRange === 0 => 150000,
            $this->input->creditScoreRange < 550 => self::MAXIMUM_LENDING_AMOUNT_CREDIT_SCORE_UNDER_650,
            default => self::MAXIMUM_LENDING_AMOUNT_CREDIT_SCORE_OVER_650,
        };
    }

    private function maxLendPropertyOwner(): float
    {
        return $this->input->isPropertyOwner() ? self::MAXIMUM_LENDING_AMOUNT_PROPERTY_OWNER : $this->maxLendNonPropertyOwner();
    }

    private function maxLendAgeVehicle(): float
    {
        return $this->getActualAgeEOT() <= 10 ? self::MAXIMUM_LENDING_AMOUNT_VEHICLE_AGE_UNDER_10 : self::MAXIMUM_LENDING_AMOUNT_VEHICLE_AGE_OVER_10;
    }

    private function maxLendEmploymentTerm(): float
    {
        return match (true) {
            $this->input->termCurrentEmployment === 0,
            $this->input->termCurrentEmployment >= 12 => self::MAXIMUM_LENDING_AMOUNT_EMPLOYMENT_TERM_OVER_12,
            default => self::MAXIMUM_LENDING_AMOUNT_EMPLOYMENT_TERM_UNDER_12,
        };
    }

    private function maxLendEmploymentType(): float
    {
        return match (true) {
            $this->input->employmentType !== EmploymentType::Casual->value => self::MAXIMUM_LENDING_AMOUNT_NON_CASUAL,
            $this->input->isPropertyOwner() => self::MAXIMUM_LENDING_AMOUNT_CASUAL_PROPERTY_OWNER,
            default => self::MAXIMUM_LENDING_AMOUNT_CASUAL_NON_PROPERTY_OWNER,
        };
    }

    private function maxLendNonPropertyOwner(): int
    {
        $ltvOffRetail = $this->getLtvOffRetail() * 100;

        return match (true) {
            $ltvOffRetail <= 90 && $ltvOffRetail > 5,
            $this->deposit() >= 10 => self::MAXIMUM_LENDING_AMOUNT_PROPERTY_OWNER,
            default => self::MAXIMUM_LENDING_AMOUNT_NON_PROPERTY_OWNER,
        };
    }

    private function getDiscountPercentage()
    {
        return $this->getDiscount() * 50;
    }

    private function getDiscountBrokerageBy()
    {
        return ($this->getDiscountPercentage() * $this->maxBrokerage) / 100;
    }

    private function getBalloonColumn()
    {
        return $this->actualTerm / 12;
    }

    private function getBalloon()
    {
        $result = DB::connection('quotes')->table('autopay_allowable_residuals')
            ->where('years', $this->getBalloonColumn())
            ->where('age', $this->getBalloonRow())
            ->first();

        if (! empty($result)) {
            return $result->rate;
        }

        return 0;
    }

    private function getMaxAllowableResidual()
    {
        return ($this->getBalloon() * $this->naf) / 100;
    }
}
