<?php

namespace App\Quotes\Institutions\AutopayConsumer;

use App\Quotes\Enums\BrokerType;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Models\Rates\AutopayBaseRate;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class Calculations
{
    const MAX_BROKERAGE_PERCENT = [
        'Asset Broker' => 5,
        'Mortgage Broker' => 2,
    ];

    const MAXIMUM_BROKER_FEE = 1490;

    const MAXIMUM_RATE = 2.0;

    const MINIMUM_TERM = 36;

    const MONTHLY_ACCOUNT_FEE = 12.50;

    const RATE_LOADINGS = [
        'Age of Vehicle' => 1.5,
        'Non property owner' => 1.5,
        'Full Electric' => -1.0,
    ];

    protected $inputs;

    protected $actualBrokerFee;

    protected $brokerType;

    protected $naf;

    protected $actualTerm;

    protected $maxBrokerage;

    public function __construct($inputs)
    {
        $this->inputs = $inputs;
        $this->actualBrokerFee = $this->getActualBrokerFee();
        $this->naf = $this->getNaf();
        $this->actualTerm = $this->getActualTerm();
        $this->maxBrokerage = $this->getMaxBrokerage();
        $this->brokerType = $this->inputs['asset_broker'] === 'Yes' ? BrokerType::AssetBroker : BrokerType::MortgageBroker;
    }

    public function getClientAge(): int
    {
        return (int) (InputHelper::getClientAge($this->inputs));
    }

    public function getVehicleAge(): float
    {
        return InputHelper::getVehicleAge($this->inputs);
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
        return min(self::MAXIMUM_BROKER_FEE, $this->inputs['requested_broker_fee']);
    }

    public function getNafBeforeFees()
    {
        return $this->inputs['amount_required'];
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
            max(self::MINIMUM_TERM, $this->inputs['term_requested']),
            $this->getMaxTerm()
        );
    }

    public function getActualAgeEOT()
    {
        return $this->getVehicleAge() + ($this->actualTerm / 12);
    }

    public function getMaxLend()
    {
        $maxLend = [];

        $maxLend['age'] = 150000;

        if ($this->getClientAge() < 22) {
            $maxLend['age'] = 20000;
        } elseif ($this->getClientAge() < 26) {
            $maxLend['age'] = 50000;
        }

        $maxLend['creditScore'] = 150000;

        if ($this->inputs['credit_score_range'] < 650) {
            $maxLend['creditScore'] = 50000;
        } elseif ($this->inputs['credit_score_range'] >= 650 && $this->inputs['credit_score_range'] < 750) {
            $maxLend['creditScore'] = 75000;
        }

        $maxLend['propOwner'] = 150000;

        if ($this->inputs['property_owner'] === 'No') {
            $maxLend['propOwner'] = 100000;
        }

        $maxLend['ageVehicle'] = 100000;

        if ($this->getActualAgeEOT() <= 10) {
            $maxLend['ageVehicle'] = 150000;
        }

        $maxLend['employment'] = 100000;

        if ($this->inputs['term_current_employment'] == 0 || $this->inputs['term_current_employment'] >= 24) {
            $maxLend['employment'] = 150000;
        }

        return min($maxLend);
    }

    public function getRetailValue()
    {
        return ($this->inputs['vehicle_condition'] == 'New') ? $this->inputs['dealer_retail'] : $this->inputs['retail_value'];
    }

    public function getLtvOffRetail()
    {
        $retail = $this->getRetailValue();

        return ($retail < 1000) ? 0 : $this->naf / $retail;
    }

    public function getMaxBrokerage()
    {
        $maxBrokeragePecentage = $this->isAssetBroker() ? self::MAX_BROKERAGE_PERCENT['Asset Broker'] : self::MAX_BROKERAGE_PERCENT['Mortgage Broker'];

        return ($this->naf * $maxBrokeragePecentage) / 100;
    }

    public function getBrokerageWithDiscount()
    {
        return $this->maxBrokerage - $this->getDiscountBrokerageBy();
    }

    public function getMaxRate(): float
    {
        return $this->isAssetBroker()
            ? $this->getRate() + $this->rateLoadings() + self::MAXIMUM_RATE
            : $this->getRate();
    }

    public function getBaseRate(): float
    {
        return $this->isAssetBroker()
            ? $this->getMaxRate() - self::MAXIMUM_RATE
            : $this->getMaxRate();
    }

    public function getMonthlyPayment($rate)
    {
        return round(CommonHelper::pmt($rate / 12, $this->actualTerm, $this->naf, $this->getActualResidualAmount(),
            CommonHelper::getPaymentTermsType($this->inputs['payment_terms'])) + self::MONTHLY_ACCOUNT_FEE, 2);
    }

    public function getWritingRateAfterDiscount()
    {
        return $this->getMaxRate() - $this->getDiscount();
    }

    public function getActualResidualAmount()
    {
        return min($this->getMaxAllowableResidual(), $this->inputs['balloon_requested']);
    }

    public function isAssetBroker(): bool
    {
        return $this->brokerType === BrokerType::AssetBroker;
    }

    public function getDiscount(): float
    {
        if (! $this->isAssetBroker()) {
            return 0.0;
        }

        return Arr::first([
            2.0,
            1.6,
            1.2,
            0.8,
            0.4,
            0.0,
        ], fn ($value) => (float) $this->inputs['customer_discount_rate'] >= $value) ?: 0.0;
    }

    public function rateLoadings(): float
    {
        return array_sum([
            'Age of Vehicle' => ($this->getActualAgeEOT() > 15)
                ? self::RATE_LOADINGS['Age of Vehicle']
                : 0.0,
            'Non property owner' => (! $this->isPropertyOwner())
                ? self::RATE_LOADINGS['Non property owner']
                : 0.0,
            'Full Electric' => ($this->inputs['electric_vehicle'] === 'Full Electric')
                ? self::RATE_LOADINGS['Full Electric']
                : 0.0,
        ]);
    }

    public function getRate(): float
    {
        return AutopayBaseRate::consumer()
            ->forBrokerType($this->brokerType)
            ->where([
                'credit_score' => $this->getCreditScoreSearch(),
                'age' => $this->getRateRow(),
                'lvr' => $this->getRateColumn(),
            ])->value('rate') ?: 0.0;
    }

    public function getRateRow(): string
    {
        $vehicleAge = $this->getVehicleAge();

        return match (true) {
            $this->inputs['vehicle_condition'] === 'New' => 'New',
            $vehicleAge <= 5 => '0-5',
            $vehicleAge <= 9 => '0-9',
            default => '10+',
        };
    }

    public function getBalloonRow(): string
    {
        $vehicleAge = $this->getVehicleAge();

        return match (true) {
            $this->inputs['vehicle_condition'] === 'New' => 'New',
            $vehicleAge <= 3 => '0-3',
            $vehicleAge >= 8 => '8+',
            default => (string) $vehicleAge,
        };
    }

    private function getRateColumn()
    {
        $ltvRetail = $this->getLtvOffRetail() * 100;

        if ($ltvRetail < 2) {
            return '>90%-110%';
        } elseif ($ltvRetail <= 90) {
            return '<=90%';
        } elseif ($ltvRetail > 90 && $ltvRetail <= 110) {
            return '>90%-110%';
        }

        return '>110%-130%';
    }

    private function getCreditScoreSearch()
    {
        $creditScore = $this->inputs['credit_score_range'];

        if ($creditScore >= 850) {
            return '850+';
        } elseif ($creditScore >= 750 && $creditScore < 850) {
            return '750-849';
        } elseif ($creditScore >= 650 && $creditScore < 750) {
            return '650-749';
        } elseif ($creditScore >= 550 && $creditScore < 650) {
            return '550-649';
        }

        return '650-749';
    }

    private function getDiscountPercentage()
    {
        return $this->getDiscount() * 50;
    }

    private function getDiscountBrokerageBy()
    {
        return ($this->getDiscountPercentage() * $this->maxBrokerage) / 100;
    }

    private function isPropertyOwner()
    {
        return $this->inputs['residential_status'] === 'Mortgage'
            || $this->inputs['residential_status'] === 'Own Outright'
            || $this->inputs['property_owner'] === 'Yes';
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
