<?php

declare(strict_types=1);

namespace App\Nodifi\Money;

use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Money\Concerns\DecoratesMoney;
use Brick\Math\BigNumber;
use Brick\Math\BigRational;
use Brick\Math\RoundingMode;
use Brick\Money\AbstractMoney;
use Brick\Money\RationalMoney as BaseRationalMoney;

/**
 * @mixin \Brick\Money\RationalMoney
 *
 * @method static \App\Nodifi\Money\Money make(\App\Nodifi\Money\Money|\Brick\Money\RationalMoney|string|int|float|null $amount, \Brick\Math\RoundingMode $roundingMode = RoundingMode::HALF_EVEN)
 */
class RationalMoney extends AbstractMoney
{
    use DecoratesMoney;
    use Makeable;

    private BaseRationalMoney $money;

    public function __construct(Money|BaseRationalMoney $money)
    {
        $this->money = match (true) {
            $money instanceof Money => new BaseRationalMoney(
                $money->getAmount()->toBigRational(),
                $money->getCurrency()
            ),
            default => $money
        };
    }

    public function dividedBy(
        RationalMoney|Money|BigNumber|int|float|string $that,
        RoundingMode $roundingMode = RoundingMode::HALF_EVEN,
    ): RationalMoney {
        if ($that instanceof RationalMoney || $that instanceof Money) {
            $that = $that->getAmount();
        }

        return new self($this->money->dividedBy($that, $roundingMode));
    }

    public function getAmount(): BigRational
    {
        return $this->money->getAmount();
    }

    public function getMoney(): BaseRationalMoney
    {
        return $this->money;
    }

    public function multipliedBy(
        Money|BigNumber|int|float|string $that,
        RoundingMode $roundingMode = RoundingMode::HALF_EVEN,
    ): RationalMoney {
        if ($that instanceof Money) {
            $that = $that->getAmount();
        }

        return new self($this->money->multipliedBy($that, $roundingMode));
    }

    public function plus(
        Money|RationalMoney|BigNumber|int|float|string $that,
    ): RationalMoney {
        if ($that instanceof Money) {
            $that = $that->getAmount();
        }

        return new self($this->money->plus($that));
    }

    public function toMoney(RoundingMode $roundingMode = RoundingMode::HALF_EVEN): Money
    {
        return Money::make(
            $this->getAmount(),
            $roundingMode
        );
    }
}
