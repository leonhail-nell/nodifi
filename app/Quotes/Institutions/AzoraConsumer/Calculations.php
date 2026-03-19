<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AzoraConsumer;

use App\Enums\LoanTerm;
use App\Enums\YesNo;
use App\Quotes\Data\Input;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Institutions\AzoraConsumer\Enums\CreditScore;
use App\Quotes\Institutions\AzoraConsumer\Exceptions\AzoraConsumerQuoteException;
use App\Quotes\Models\Rates\AzoraConsumerBaseRate;

class Calculations implements Definitions
{
    public readonly float $naf;

    protected float $actualBrokerFee;

    protected int $actualTerm;

    protected float $maxBrokerage;

    public function __construct(protected Input $input)
    {
        $this->actualBrokerFee = $this->getActualBrokerFee();
        $this->naf = $this->getNaf();
        $this->actualTerm = $this->getActualTerm();
        $this->maxBrokerage = $this->getMaxBrokerage();
    }

    public function getActualTerm(): int
    {
        return (int) min(
            max(self::MINIMUM_TERM, $this->input->termRequested),
            $this->getMaxTerm()
        );
    }

    public function getMaxAllowableLTV(): int
    {
        if ($this->naf < 25000) {
            return self::MAX_ALLOWABLE_LTV;
        }

        return self::MIN_ALLOWABLE_LTV;
    }

    public function getActualBrokerFee(): float
    {
        return (float) min($this->input->requestedBrokerFee, self::MAX_BROKER_FEE);
    }

    public function getTotalActualFees(): float
    {
        return (float) $this->getActualBrokerFee() + self::LENDER_FEE + $this->getRiskFee();
    }

    public function getRetailValue(): float
    {
        return $this->input->vehicleCondition?->isNew()
            ? $this->input->dealerRetail
            : $this->input->retailValue;
    }

    public function getLtvOffRetail(): float
    {
        if ($this->getRetailValue() < 1000) {
            return 0;
        }

        return $this->getNaf() / $this->getRetailValue();
    }

    public function getNaf(): float
    {
        return $this->input->amountRequired + $this->getTotalActualFees();
    }

    public function getMaxBrokerage(): float
    {
        return ($this->input->amountRequired * self::MAX_BROKERAGE) / 100;
    }

    public function getRate(): float
    {
        $creditScore = $this->getCreditScore();

        $rate = AzoraConsumerBaseRate::where([
            'credit_score' => $creditScore->value,
        ])->value('rate');

        throw_if(empty($rate), AzoraConsumerQuoteException::noBaseRateFound($creditScore));

        return (float) $rate;
    }

    public function getBaseRate(): float
    {
        return $this->getRate() - 2;
    }

    public function getCustomerRates(): array
    {
        return [
            'actual' => $this->getWritingRate(),
            'base' => $this->getBaseRate(),
            'max' => $this->getRate(),
        ];
    }

    public function getMonthlyPayment(): array
    {
        $rate = $this->getRate();

        return [
            'actual' => CommonHelper::pmt($this->getWritingRate() / 12, $this->actualTerm, $this->naf, 0, 0) + self::MONTHLY_ACCOUNT_FEE,
            'base' => CommonHelper::pmt(($rate - 2) / 12, $this->actualTerm, $this->naf, 0, 0) + self::MONTHLY_ACCOUNT_FEE,
            'max' => CommonHelper::pmt($rate / 12, $this->actualTerm, $this->naf, 0, 0) + self::MONTHLY_ACCOUNT_FEE,
        ];
    }

    public function commissionIncGstBase(): float
    {
        return match (true) {
            $this->actualTerm >= 60 => $this->getMaxBrokerage() / 2,
            $this->actualTerm === 48 => ($this->getMaxBrokerage() / 2) * 0.8,
            $this->actualTerm < 48 => ($this->getMaxBrokerage() / 2) * 0.6,
            default => 0.0,
        };
    }

    public function commissionIncGstMax(): float
    {
        return match (true) {
            $this->actualTerm >= 60 => $this->getMaxBrokerage() / 2,
            $this->actualTerm === 48 => $this->getMaxBrokerage() * 0.8,
            $this->actualTerm < 48 => $this->getMaxBrokerage() * 0.6,
            default => 0.0,
        };
    }

    public function getMaxLend(): int
    {
        $creditScore = $this->input->creditScoreRange;

        return match (true) {
            $this->input->clientAge < 25 => 35000,
            $this->input->previousBankrupt === YesNo::Yes => 75000,
            $creditScore > 621 => 100000,
            $creditScore > 400 || $creditScore === 0 => 50000,
            $creditScore > 300 => 35000,
            $creditScore > 0 => 25000,
            default => 0
        };
    }

    public function getRiskFee(): int
    {
        if ($this->getRate() > 15) {
            return self::RISK_FEE;
        }

        return 0;
    }

    public function getComparisonRate(): float
    {
        return round(CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12, 2);
    }

    public function getMaxTerm(): int
    {
        return (int) min($this->getMaxTermAgeOfAsset(), $this->getMaxTermProfile());
    }

    public function getCreditScore(): CreditScore
    {
        return match (true) {
            $this->input->previousBankrupt === YesNo::Yes => CreditScore::Bankrupt,
            $this->input->creditScoreRange > 832 => CreditScore::Excellent,
            $this->input->creditScoreRange > 725 => CreditScore::VeryGood,
            $this->input->creditScoreRange > 621 => CreditScore::Good,
            ($this->input->creditScoreRange > 509 || $this->input->creditScoreRange === 0) => CreditScore::Fair,
            $this->input->creditScoreRange > 400 => CreditScore::Poor,
            default => CreditScore::VeryPoor,
        };
    }

    public function actualBrokerage(): float
    {
        if ($this->actualTerm >= 60) {
            return $this->getMaxBrokerage() - $this->getDiscountBrokerageBy();
        }

        return match ($this->actualTerm) {
            48 => $this->getBrokerageWithDiscount() * 0.8,
            36 => $this->getBrokerageWithDiscount() * 0.6,
            default => 0.0,
        };
    }

    private function getMaxTermAgeOfAsset(): int
    {
        $age = $this->input->securityAge();

        return match (true) {
            $age < 14 => LoanTerm::TERM_84_MONTHS->value,
            $age < 15 => LoanTerm::TERM_72_MONTHS->value,
            $age < 16 => LoanTerm::TERM_60_MONTHS->value,
            $age < 17 => LoanTerm::TERM_48_MONTHS->value,
            $age < 18 => LoanTerm::TERM_36_MONTHS->value,
            default => 0
        };
    }

    private function getMaxTermProfile(): int
    {
        if ($this->getRate() > 11) {
            return LoanTerm::TERM_60_MONTHS->value;
        }

        return LoanTerm::TERM_84_MONTHS->value;
    }

    private function getWritingRate(): float
    {
        if (($rate = $this->getRate()) > 0) {
            return $rate - $this->getDiscount();
        }

        return 0;
    }

    private function getDiscount(): int
    {
        return match (true) {
            $this->input->isAssetBroker(),
            $this->input->customerDiscountRate > 1 => 2,
            $this->input->customerDiscountRate > 0 => 1,
            default => 0,
        };
    }

    private function getDiscountPercentage(): float
    {
        return $this->getDiscount() * self::DISCOUNT_PERCENTAGE;
    }

    private function getDiscountBrokerageBy(): float
    {
        return ($this->maxBrokerage * $this->getDiscountPercentage()) / 100;
    }

    private function getBrokerageWithDiscount(): float
    {
        return $this->maxBrokerage - $this->getDiscountBrokerageBy();
    }

    private function getComparisonRatePMT(): float
    {
        $pv = self::COMPARISON_RATE + self::LENDER_FEE;

        return round(CommonHelper::pmt($this->getWritingRate() / 12, 60, $pv, 0, 0) + self::MONTHLY_ACCOUNT_FEE, 2);
    }
}
