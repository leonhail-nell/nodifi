<?php

declare(strict_types=1);

namespace App\Nodifi\Money;

use App\Data\MoneyData;
use App\Nodifi\Concerns\Makeable;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\Values\Schema;
use Brick\Math\BigDecimal;
use Brick\Math\BigNumber;
use Brick\Math\RoundingMode;
use Brick\Money\AbstractMoney;
use Brick\Money\Currency;
use Brick\Money\Money as BaseMoney;
use InvalidArgumentException;

/**
 * @mixin \Brick\Money\Money
 */
class Money extends AbstractMoney implements HasOpenApiSchema
{
    use Makeable;

    private BaseMoney $money;

    /**
     * @param  \App\Nodifi\Money\Money|\Brick\Money\Money|string|int|float|null  $amount
     */
    public function __construct($amount)
    {
        $amount = BigNumber::of(match (true) {
            is_null($amount) => 0,
            $amount instanceof AbstractMoney => $amount->getAmount(),
            is_array($amount) => $amount['amount'] ?? 0,
            default => $amount
        });

        $this->money = BaseMoney::of($amount, Currency::of('AUD'), roundingMode: RoundingMode::DOWN);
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

    public function dividedBy(BigNumber|int|float|string $that, int $roundingMode = RoundingMode::HALF_UP): Money
    {
        return static::make($this->money->dividedBy($that, $roundingMode));
    }

    public function getAmount(): BigNumber
    {
        return $this->money->getAmount();
    }

    public function getCurrency(): Currency
    {
        return $this->money->getCurrency();
    }

    public function getMoney(): BaseMoney
    {
        return $this->money;
    }

    public function multipliedBy(BigNumber|int|float|string $that, int $roundingMode = RoundingMode::HALF_UP): Money
    {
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

    public function toDecimal(): string
    {
        return $this->getAmount()->__toString();
    }

    public function toDollars(): string
    {
        return $this->money->formatTo('en_AU');
    }

    public function toFloat(): float
    {
        return (float) $this->toDecimal();
    }

    public function toInteger(): int
    {
        return (int) $this->getAmount()->toBigDecimal()->getIntegralPart();
    }

    public function __call($name, $arguments)
    {
        // Because the Money library requires passing of Money instances to its
        // various methods we need to ensure we pass the underlying instance.
        $arguments = static::normaliseArguments($arguments);

        $result = $this->money->{$name}(...$arguments);

        // But given our app code will always want an instance of Nodifi\Money,
        // which is responsible for always using AUD, convert the other way.
        if ($result instanceof BaseMoney) {
            $result = new static($result);
        }

        return $result;
    }

    public function __toString(): string
    {
        return $this->money->__toString();
    }

    public static function __callStatic($name, $arguments)
    {
        $arguments = static::normaliseArguments($arguments);

        $result = BaseMoney::{$name}(...$arguments);

        // Given our app code will always want an instance of Nodifi\Money,
        // which is responsible for always using AUD, convert Money back.
        if ($result instanceof BaseMoney) {
            $result = new static($result);
        }

        return $result;
    }

    private static function normaliseArguments(array $arguments = []): array
    {
        return array_map(fn ($argument) => match (true) {
            $argument instanceof Money => $argument->getMoney(),
            is_float($argument) => (string) $argument,
            default => $argument
        }, $arguments);
    }

    public static function openApiSchema(): Schema
    {
        return MoneyData::openApiSchema();
    }
}
