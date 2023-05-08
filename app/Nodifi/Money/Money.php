<?php

declare(strict_types=1);

namespace App\Nodifi\Money;

use App\Nodifi\Concerns\Makeable;
use Illuminate\Support\Facades\App;
use Money\Formatter\DecimalMoneyFormatter;
use Money\Formatter\IntlMoneyFormatter;
use Money\Money as BaseMoney;

/**
 * @mixin \Money\Money
 */
class Money
{
    use Makeable;

    private BaseMoney $money;

    /**
     * @param  \Money\Money|string|int|float|null  $amount
     */
    public function __construct($amount)
    {
        if ($amount instanceof BaseMoney) {
            $this->money = $amount;

            return;
        }

        if ($amount instanceof Money) {
            /** @var \Money\Money $amount */
            $this->money = BaseMoney::AUD($amount->getAmount());

            return;
        }

        $this->money = BaseMoney::AUD(
            bcmul('100', (string) ($amount ?: 0))
        );
    }

    public function getMoney(): BaseMoney
    {
        return $this->money;
    }

    public function toDecimal(): string
    {
        return App::make(DecimalMoneyFormatter::class)->format($this->money);
    }

    public function toDollars(): string
    {
        return App::make(IntlMoneyFormatter::class)->format($this->money);
    }

    public function toFloat(): float
    {
        return (float) $this->toDecimal();
    }

    public function toInteger(): int
    {
        return (int) bcmul('1', $this->toDecimal(), 0);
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
}
