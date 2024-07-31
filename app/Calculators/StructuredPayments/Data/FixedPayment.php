<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Data;

use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Enums\FinancialMethod;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

final readonly class FixedPayment
{
    private function __construct(
        public Money $ofAmount,
        public Money $amount,
        public BigDecimal $percentage,
        public FinancialMethod $method,
    ) {}

    public static function forMethod(
        FinancialMethod $method,
        Money $amount,
        Money $ofAmount,
        BigDecimal $percentage,
    ): static {
        return match ($method) {
            FinancialMethod::Dollar => self::amount($amount, $ofAmount),
            FinancialMethod::Percentage => self::percentage($percentage, $ofAmount),
        };
    }

    public static function amount(Money $amount, Money $ofAmount): static
    {
        if ($ofAmount->isZero()) {
            return new static(
                ofAmount: Money::make(0),
                amount: Money::make(0),
                percentage: BigDecimal::of(0),
                method: FinancialMethod::Dollar,
            );
        }

        $percentage = BigDecimal::of(
            $amount
                ->toRational()
                ->dividedBy($ofAmount->getAmount(), RoundingMode::HALF_EVEN)
                ->getAmount()
                ->toFloat()
        )->toScale(AmortisationCalculator::SCALE, RoundingMode::HALF_EVEN);

        return new self(
            ofAmount: $ofAmount,
            amount: $amount,
            percentage: $percentage,
            method: FinancialMethod::Dollar,
        );
    }

    public static function percentage(BigDecimal $percentage, Money $ofAmount): static
    {
        $percentage = $percentage->dividedBy(
            that: 100,
            scale: AmortisationCalculator::PRECISION,
            roundingMode: RoundingMode::HALF_EVEN
        );

        return new self(
            ofAmount: $ofAmount,
            amount: $ofAmount->multipliedBy($percentage, RoundingMode::HALF_EVEN),
            percentage: $percentage,
            method: FinancialMethod::Percentage,
        );
    }
}
