<?php

declare(strict_types=1);

namespace App\Nodifi\Money\Concerns;

use App\Nodifi\Money\Money;
use App\Nodifi\Money\RationalMoney;
use Brick\Money\Currency;
use Brick\Money\Money as MoneyMoney;
use Brick\Money\RationalMoney as MoneyRationalMoney;

trait DecoratesMoney
{
    private static function normaliseArguments(array $arguments = []): array
    {
        return array_map(fn ($argument) => match (true) {
            $argument instanceof RationalMoney => $argument->getMoney(),
            $argument instanceof Money => $argument->getMoney(),
            is_float($argument) => (string) $argument,
            default => $argument
        }, $arguments);
    }

    private static function decoratedClass(): string
    {
        return match (static::class) {
            Money::class => MoneyMoney::class,
            RationalMoney::class => MoneyRationalMoney::class
        };
    }

    public function getCurrency(): Currency
    {
        return $this->money->getCurrency();
    }

    public function __toString(): string
    {
        return $this->money->__toString();
    }

    public function __call($name, $arguments)
    {
        // Because the Money library requires passing of Money instances to its
        // various methods we need to ensure we pass the underlying instance.
        $arguments = static::normaliseArguments($arguments);

        $result = $this->money->{$name}(...$arguments);

        // But given our app code will always want an instance of Nodifi\Money,
        // which is responsible for always using AUD, convert the other way.
        if ($result::class === static::decoratedClass()) {
            $result = new static($result);
        }

        return $result;
    }

    public static function __callStatic($name, $arguments)
    {
        // Because the Money library requires passing of Money instances to its
        // various methods we need to ensure we pass the underlying instance.
        $arguments = static::normaliseArguments($arguments);

        $result = static::decoratedClass()::{$name}(...$arguments);

        // Given our app code will always want an instance of Nodifi\Money,
        // which is responsible for always using AUD, convert Money back.
        if ($result::class === static::decoratedClass()) {
            $result = new static($result);
        }

        return $result;
    }
}
