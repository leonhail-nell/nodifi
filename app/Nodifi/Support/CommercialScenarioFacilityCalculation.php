<?php

declare(strict_types=1);

namespace App\Nodifi\Support;

use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Enums\CommercialLending\RepaymentType;
use App\Models\Application\CommercialScenarioFacility;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use InvalidArgumentException;
use MathPHP\Finance;

final readonly class CommercialScenarioFacilityCalculation
{
    private function __construct(
        private Money $amountFinanced,
        private int $termInMonths,
        private RepaymentType $repaymentType,
        private float $interestRate,
        private float $buffer,
    ) {}

    public static function make(
        Money $amountFinanced,
        int $termInMonths,
        RepaymentType $repaymentType,
        float $interestRate,
        float $buffer,
    ): self {
        return new self($amountFinanced, $termInMonths, $repaymentType, $interestRate, $buffer);
    }

    public static function forExistingFacility(CommercialScenarioFacility $commercialScenarioFacility): self
    {
        $existingAmountFinanced = self::ensureHasAmountFinanced($commercialScenarioFacility->existing_amount_financed);

        return new self(
            amountFinanced: $existingAmountFinanced,
            termInMonths: $commercialScenarioFacility->existing_term,
            repaymentType: $commercialScenarioFacility->existing_repayment_type,
            interestRate: $commercialScenarioFacility->existing_interest_rate,
            buffer: $commercialScenarioFacility->existing_interest_rate_buffer
        );
    }

    public static function forProposedFacility(CommercialScenarioFacility $commercialScenarioFacility): self
    {
        $proposedAmountFinanced = self::ensureHasAmountFinanced($commercialScenarioFacility->proposed_amount_financed);

        return new self(
            amountFinanced: $proposedAmountFinanced,
            termInMonths: $commercialScenarioFacility->proposed_term,
            repaymentType: $commercialScenarioFacility->proposed_repayment_type,
            interestRate: $commercialScenarioFacility->proposed_interest_rate,
            buffer: $commercialScenarioFacility->proposed_interest_rate_buffer
        );
    }

    private static function ensureHasAmountFinanced(?Money $amountFinanced): Money
    {
        throw_if(
            is_null($amountFinanced),
            new InvalidArgumentException('Amount financed must be provided')
        );

        return $amountFinanced;
    }

    public function actualMonthlyRepayment(): Money
    {
        return $this->performCalculation();
    }

    public function actualAnnualRepayment(): Money
    {
        return $this->performCalculation(isAnnual: true);
    }

    public function bufferMonthlyRepayment(): Money
    {
        return $this->performCalculation(addBuffer: true);
    }

    public function bufferAnnualRepayment(): Money
    {
        return $this->performCalculation(isAnnual: true, addBuffer: true);
    }

    public function actualAnnualEstimatedInterestPaid(): Money
    {
        // This calculation represents a "simple calculation" that brokers use
        // to estimate the interest paid on a proposed loan. It is commonly
        // adopted, and therefore we use it here.
        return $this->amountFinanced->multipliedBy($this->normaliseInterestRate(
            isAnnual: true,
            addBuffer: false,
        ));
    }

    public function bufferedAnnualEstimatedInterestPaid(): Money
    {
        // This calculation represents a "simple calculation" that brokers use
        // to estimate the interest paid on a proposed loan. It is commonly
        // adopted, and therefore we use it here.
        return $this->amountFinanced->multipliedBy($this->normaliseInterestRate(
            isAnnual: true,
            addBuffer: true,
        ));
    }

    private function performCalculation(bool $isAnnual = false, bool $addBuffer = false): Money
    {
        // Protect against values that cause the FinancePHP `pmt` and `ipmt` functions to either
        // throw or return NAN values
        if ($this->termInMonths === 0 || $this->normaliseInterestRate($isAnnual, $addBuffer) === 0.0) {
            return Money::make(0);
        }

        return match ($this->repaymentType) {
            RepaymentType::PrincipalAndInterest => $this->principalAndInterest($isAnnual, $addBuffer),
            RepaymentType::InterestOnly => $this->interestOnly($isAnnual, $addBuffer),
        };
    }

    private function principalAndInterest(bool $isAnnual = false, bool $addBuffer = false): Money
    {
        return Money::make(
            abs(Finance::pmt(
                rate: $this->normaliseInterestRate(isAnnual: false, addBuffer: $addBuffer),
                periods: $this->termInMonths,
                present_value: $this->amountFinanced->toFloat(),
                future_value: 0,
            ))
        )->multipliedBy($isAnnual ? 12 : 1);
    }

    private function interestOnly(bool $isAnnual = false, bool $addBuffer = false): Money
    {
        return Money::make(
            abs(Finance::ipmt(
                rate: $this->normaliseInterestRate(isAnnual: false, addBuffer: $addBuffer),
                period: 1,
                periods: $this->termInMonths,
                present_value: $this->amountFinanced->toFloat(),
                future_value: $this->amountFinanced->toFloat(),
            ))
        )->multipliedBy($isAnnual ? 12 : 1);
    }

    /**
     * Normalises the input interest rates, these should be in there real float forms, so a 5%
     * interest rate is input as `5.0`
     *
     * The calculations in FinancePHP require these to be a fraction of 1, so 5% becomes 5.0 becomes 0.05
     */
    private function normaliseInterestRate(bool $isAnnual = false, bool $addBuffer = false): float
    {
        // Check to see if we need to add the buffer interest rate
        $bufferedRate = BigDecimal::of(
            $addBuffer
                ? $this->interestRate + $this->buffer
                : $this->interestRate
        );

        // We don't want to divide by zero
        if ($bufferedRate->isZero()) {
            return 0.0;
        }

        // Calculate a monthly interest rate from an annual one
        $finalRate = $isAnnual ? $bufferedRate : $bufferedRate->dividedBy(
            that: 12,
            scale: AmortisationCalculator::PRECISION,
            roundingMode: RoundingMode::HALF_EVEN,
        );

        // Fractionalise the interest rate, e.g. turns 5% into 0.05
        return $finalRate->dividedBy(
            that: 100,
            scale: AmortisationCalculator::PRECISION,
            roundingMode: RoundingMode::HALF_EVEN,
        )->toFloat();
    }
}
