<?php

declare(strict_types=1);

namespace App\Nodifi\Money;

use App\Nodifi\Money\Concerns\DecoratesMoney;
use Brick\Math\BigRational;
use Brick\Math\RoundingMode;
use Brick\Money\AbstractMoney;
use Brick\Money\RationalMoney as BaseRationalMoney;

class RationalMoney extends AbstractMoney
{
    use DecoratesMoney;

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

    public function getAmount(): BigRational
    {
        return $this->money->getAmount();
    }

    public function getMoney(): BaseRationalMoney
    {
        return $this->money;
    }

    public function toMoney(int $roundingMode = RoundingMode::HALF_EVEN): Money
    {
        return Money::make(
            $this->getAmount(),
            $roundingMode
        );
    }
}
