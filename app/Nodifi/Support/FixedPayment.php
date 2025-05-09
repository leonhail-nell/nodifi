<?php

declare(strict_types=1);

namespace App\Nodifi\Support;

use App\Calculators\Constants;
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
    ): self {
        return match ($method) {
            FinancialMethod::Dollar => self::amount($amount, $ofAmount),
            FinancialMethod::Percentage => self::percentage($percentage, $ofAmount),
        };
    }

    public static function amount(Money $amount, Money $ofAmount): self
    {
        $percentage = $ofAmount->isZero() ? BigDecimal::zero() : BigDecimal::of(
            $amount
                ->toRational()
                ->dividedBy($ofAmount->getAmount(), RoundingMode::HALF_EVEN)
                ->getAmount()
                ->toFloat()
        )->toScale(Constants::DEFAULT_SCALE, RoundingMode::HALF_EVEN);

        return new self(
            ofAmount: $ofAmount,
            amount: $amount,
            percentage: $percentage,
            method: FinancialMethod::Dollar,
        );
    }

    public static function percentage(BigDecimal $percentage, Money $ofAmount): self
    {
        $percentage = $percentage->dividedBy(
            that: 100,
            scale: Constants::DEFAULT_PRECISION,
            roundingMode: RoundingMode::HALF_EVEN
        );

        return new self(
            ofAmount: $ofAmount,
            amount: $ofAmount->multipliedBy($percentage, RoundingMode::HALF_EVEN),
            percentage: $percentage,
            method: FinancialMethod::Percentage,
        );
    }

    public function asPercent(): BigDecimal
    {
        return $this->percentage
            ->multipliedBy(100)
            ->toScale(2, RoundingMode::HALF_UP);
    }

    public function formatted(bool $includePercent = true): string
    {
        return $includePercent
            ? sprintf('%s (%s%%)', $this->amount->toDollars(), $this->asPercent())
            : $this->amount->toDollars();
    }
}
