<?php

namespace Tests\Unit;

use App\Nodifi\Money\Money;
use Brick\Money\Currency;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class MoneyTest extends TestCase
{
    #[Test]
    public function it_always_uses_aud(): void
    {
        $this->assertEquals(Money::make(10000)->getCurrency(), Currency::ofCountry('AU'));
    }

    #[Test]
    public function it_can_convert_money_to_decimal(): void
    {
        $this->assertSame('10000.00', Money::make(10000)->toDecimal());
        $this->assertSame('5000.10', Money::make(5000.10)->toDecimal());
        $this->assertSame('0.00', Money::make(0)->toDecimal());
        $this->assertSame('0.00', Money::make(null)->toDecimal());
    }

    #[Test]
    public function it_can_convert_money_to_dollars(): void
    {
        $this->assertSame('$10,000.00', Money::make(10000)->toDollars());
        $this->assertSame('$5,000.10', Money::make(5000.10)->toDollars());
        $this->assertSame('$0.00', Money::make(0)->toDollars());
        $this->assertSame('$0.00', Money::make(null)->toDollars());
    }

    #[Test]
    public function it_can_convert_money_to_float(): void
    {
        $this->assertSame(10000.00, Money::make(10000)->toFloat());
        $this->assertSame(5000.10, Money::make(5000.10)->toFloat());
        $this->assertSame(0.0, Money::make(0)->toFloat());
        $this->assertSame(0.0, Money::make(null)->toFloat());
    }

    #[Test]
    public function it_can_convert_money_to_integer(): void
    {
        $this->assertSame(10000, Money::make(10000)->toInteger());
        $this->assertSame(5000, Money::make(5000.10)->toInteger());
        $this->assertSame(5000, Money::make(5000.60)->toInteger());
        $this->assertSame(0, Money::make(0)->toInteger());
        $this->assertSame(0, Money::make(null)->toInteger());
    }

    #[Test]
    public function it_can_resolve_money_from_serialised_json(): void
    {
        $this->assertEquals(
            $money = Money::make(100),
            Money::make($money->jsonSerialize())
        );
    }

    #[Test]
    public function it_can_call_static_methods_on_base_class(): void
    {
        $this->assertEquals(
            '8.00',
            Money::min(Money::make(10), Money::make(8))->toDecimal()
        );
    }

    #[Test]
    public function it_can_negate_a_money_instance(): void
    {
        $this->assertEquals(
            Money::make(-10_000),
            Money::make(10_000)->negated()
        );
    }
}
