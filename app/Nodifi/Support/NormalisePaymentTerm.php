<?php

declare(strict_types=1);

namespace App\Nodifi\Support;

use App\Nodifi\Contracts\AnnualisedFrequency;
use App\Nodifi\Enum\Values\Frequency;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

final readonly class NormalisePaymentTerm
{
    private function __construct(
        private AnnualisedFrequency $paymentFrequency,
        private float $term,
        private bool $termIsInMonths,
    ) {}

    public static function fromMonths(
        AnnualisedFrequency $paymentFrequency,
        float $numberOfMonths,
    ): self {
        return new self(
            paymentFrequency: $paymentFrequency,
            term: $numberOfMonths,
            termIsInMonths: true,
        );
    }

    public static function fromPayments(
        AnnualisedFrequency $paymentFrequency,
        float $numberOfPayments,
    ): self {
        return new self(
            paymentFrequency: $paymentFrequency,
            term: $numberOfPayments,
            termIsInMonths: false,
        );
    }

    public function numberOfMonths(): float
    {
        return $this->termIsInMonths ? $this->term : BigDecimal::of($this->term ?: 0)
            ->multipliedBy(Frequency::monthly()->annualMultiplier())
            ->dividedBy($this->paymentFrequency->annualMultiplier(), 2, RoundingMode::HALF_UP)
            ->toScale(1, RoundingMode::HALF_UP)
            ->toFloat();
    }

    public function numberOfMonthsInclusive(): int
    {
        return $this->termIsInMonths ? (int) ceil($this->term) : BigDecimal::of($this->term ?: 0)
            ->multipliedBy(Frequency::monthly()->annualMultiplier())
            ->dividedBy($this->paymentFrequency->annualMultiplier(), 2, RoundingMode::HALF_UP)
            ->toScale(0, RoundingMode::UP)
            ->toInt();
    }

    public function numberOfPayments(): float
    {
        return ! $this->termIsInMonths ? $this->term : BigDecimal::of($this->term ?: 0)
            ->multipliedBy($this->paymentFrequency->annualMultiplier())
            ->dividedBy(Frequency::monthly()->annualMultiplier(), 2, RoundingMode::HALF_UP)
            ->toScale(1, RoundingMode::HALF_UP)
            ->toFloat();
    }
}
