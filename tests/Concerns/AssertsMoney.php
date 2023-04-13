<?php

namespace Tests\Concerns;

use App\Nodifi\Money\Money;

trait AssertsMoney
{
    /**
     * @param  int|string|float|null  $amount
     */
    public function assertSameAmount($amount, Money $money)
    {
        $this->assertEquals(Money::make($amount ?: 0), $money);
    }
}
