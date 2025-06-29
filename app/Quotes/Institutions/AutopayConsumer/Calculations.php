<?php

namespace App\Quotes\Institutions\AutopayConsumer;

use App\Quotes\Data\Input;
use App\Quotes\Enums\BrokerType;
use App\Quotes\Enums\EmploymentType;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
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

    public function getMaxLend()
    {
        $maxLend = [
            'age' => match (true) {
                $this->input->applicantAge() < 22 => 20000,
                $this->input->applicantAge() < 26 => 50000,
                default => 150000,
            },

            'creditScore' => match (true) {
                $this->input->creditScoreRange != 0 && $this->input->creditScoreRange < 650 => 50000,
                $this->input->creditScoreRange >= 650 && $this->input->creditScoreRange < 750 => 75000,
                default => 150000,
            },

            'propOwner' => $this->input->isPropertyOwner() ? 150000 : 100000,

            'ageVehicle' => $this->getActualAgeEOT() <= 10 ? 150000 : 100000,

            'employment' => ($this->input->termCurrentEmployment === 0 || $this->input->termCurrentEmployment >= 24) ? 150000 : 100000,

            'casuals' => $this->input->employmentType !== EmploymentType::Casual->value
                ? 150000
                : ($this->input->isPropertyOwner() ? 100000 : 50000),
        ];

        return min($maxLend);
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
            ? static::MAX_BROKERAGE_PERCENT['Asset Broker']
            : static::MAX_BROKERAGE_PERCENT['Mortgage Broker'];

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
            : $this->getRate();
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
                ? static::RATE_LOADINGS['Age of Vehicle']
                : 0.0,
            'Non property owner' => (! $this->input->isPropertyOwner())
                ? static::RATE_LOADINGS['Non property owner']
                : 0.0,
            'Full Electric' => ($this->input['electric_vehicle'] === 'Full Electric')
                ? static::RATE_LOADINGS['Full Electric']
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
            $this->input['vehicle_condition'] === 'New' => 'New',
            $vehicleAge <= 5 => '0-5',
            $vehicleAge <= 9 => '0-9',
            default => '10+',
        };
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
        $creditScore = $this->input['credit_score_range'];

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
