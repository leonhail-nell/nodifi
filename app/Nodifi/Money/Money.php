<?php

declare(strict_types=1);

namespace App\Nodifi\Money;

use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Contracts\AnnualisedFrequency;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Concerns\DecoratesMoney;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Brick\Math\BigDecimal;
use Brick\Math\BigNumber;
use Brick\Math\RoundingMode;
use Brick\Money\AbstractMoney;
use Brick\Money\Currency;
use Brick\Money\Money as BaseMoney;
use InvalidArgumentException;
use RuntimeException;

/**
 * @mixin \Brick\Money\Money
 *
 * @method static \App\Nodifi\Money\Money make(\App\Nodifi\Money\Money|\Brick\Money\Money|string|int|float|null $amount, \Brick\Math\RoundingMode $roundingMode = RoundingMode::HALF_EVEN)
 */
class Money extends AbstractMoney
{
    use DecoratesMoney;
    use Makeable;

    private BaseMoney $money;

    /**
     * @param  \App\Nodifi\Money\Money|\Brick\Money\Money|array{amount: string, currency: string}|int|float|null  $amount
     */
    public function __construct(
        Money|BaseMoney|array|string|int|float|null $amount = 0,
        RoundingMode $roundingMode = RoundingMode::HALF_EVEN,
    ) {
        $amount = BigNumber::of(match (true) {
            is_null($amount) => 0,
            $amount instanceof AbstractMoney => $amount->getAmount(),
            is_array($amount) => $amount['amount'] ?? 0,
            default => $amount
        });

        $this->money = BaseMoney::of($amount, Currency::of('AUD'), roundingMode: $roundingMode);
    }

    public static function makeWhen(
        Money|BaseMoney|string|int|float|null $amount,
        RoundingMode $roundingMode = RoundingMode::HALF_EVEN,
    ): ?self {
        return filled($amount) ? self::make($amount, $roundingMode) : null;
    }

    public function add(Money ...$addends): Money
    {
        return static::make(array_reduce($addends, function (BigDecimal $amount, Money $addend) {
            if ($this->money->getCurrency() != $addend->getCurrency()) {
                throw new InvalidArgumentException('Currencies must be identical');
            }

            return $amount->plus($addend->getAmount());
        }, $this->getAmount()));
    }

    public function dividedBy(
        BigNumber|int|float|string $that,
        RoundingMode $roundingMode = RoundingMode::HALF_EVEN,
    ): Money {
        return static::make($this->money->dividedBy($that, $roundingMode));
    }

    public function getAmount(): BigNumber
    {
        return $this->money->getAmount();
    }

    public function getMoney(): BaseMoney
    {
        return $this->money;
    }

    public function minus(
        AbstractMoney|BigNumber|int|float|string $that,
        RoundingMode $roundingMode = RoundingMode::UNNECESSARY,
    ): Money {
        return static::make($this->money->minus($that, $roundingMode));
    }

    public function multipliedBy(
        BigNumber|int|float|string $that,
        RoundingMode $roundingMode = RoundingMode::HALF_EVEN,
    ): Money {
        return static::make($this->money->multipliedBy($that, $roundingMode));
    }

    public function ratioOf(Money $money): string
    {
        if ($money->isZero()) {
            throw new InvalidArgumentException('Cannot calculate a ratio of zero');
        }

        if ($this->money->getCurrency() != $money->getCurrency()) {
            throw new InvalidArgumentException('Currencies must be identical');
        }

        return $this->money->quotient(
            $money->getAmount(),
        )->getAmount()->__toString();
    }

    public function percentageOf(
        Money $divisor,
        int $scale = 2,
        RoundingMode $roundingMode = RoundingMode::HALF_UP,
        bool $throwZeroException = false,
    ): BigDecimal {
        if ($this->money->getCurrency() !== $divisor->getCurrency()) {
            throw new InvalidArgumentException('Currencies must be identical');
        }

        if ($divisor->isZero() && $throwZeroException) {
            throw new InvalidArgumentException('Cannot calculate a percentage with zero divisor');
        }

        if ($divisor->isZero()) {
            return BigDecimal::zero();
        }

        return $this->getAmount()
            ->toBigDecimal()
            ->multipliedBy(100)
            ->dividedBy($divisor->getAmount(), $scale, $roundingMode);
    }

    public function negated(): Money
    {
        return static::make($this->money->negated());
    }

    public function toDecimal(): string
    {
        return $this->getAmount()->__toString();
    }

    public function toDollars(bool $allowWholeNumber = false): string
    {
        return $this->money->formatTo('en_AU', allowWholeNumber: $allowWholeNumber);
    }

    public function toFloat(): float
    {
        return (float) $this->toDecimal();
    }

    public function toInteger(): int
    {
        return (int) $this->getAmount()->toBigDecimal()->getIntegralPart();
    }

    public function toRational(): RationalMoney
    {
        return new RationalMoney($this);
    }

    public function normaliseFrequency(
        AnnualisedFrequency $current,
        Frequency $new,
    ): self {
        $normaliser = NormalisePaymentFrequency::make(
            $current,
            $this
        );

        return static::make(match ($new) {
            Frequency::daily() => $normaliser->toDaily(),
            Frequency::weekly() => $normaliser->toWeekly(),
            Frequency::fortnightly() => $normaliser->toFortnightly(),
            Frequency::monthly() => $normaliser->toMonthly(),
            Frequency::quarterly() => $normaliser->toQuarterly(),
            Frequency::halfYearly() => $normaliser->toHalfYearly(),
            Frequency::annual() => $normaliser->toAnnual(),
            Frequency::structured() => $normaliser->toStructured(),
            default => new RuntimeException("Cannot normalise unsupported frequency `{$new}`.")
        });
    }

    /**
     * Adds GST to the value.
     */
    public function addGst(): Money
    {
        return $this->multipliedBy(1.1);
    }

    /**
     * Removes GST from the value.
     */
    public function removeGst(): Money
    {
        return $this
            ->toRational()
            ->dividedBy(11)
            ->multipliedBy(10)
            ->toMoney();
    }

    public function nullIfZero(): ?Money
    {
        return $this->isZero() ? null : $this;
    }
}
