<?php

namespace Tests\Feature\Quotes;

use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

abstract class LenderQuoteTest extends TenantedTestCase
{
    use MocksGuzzle;

    abstract public function it_runs_a_quote();

    public function assertLender(string $lender, object $lenders, string $key, $value)
    {
        $this->assertSame($value, data_get($lenders, "{$lender}.actual-payment.{$key}"));
    }
}
