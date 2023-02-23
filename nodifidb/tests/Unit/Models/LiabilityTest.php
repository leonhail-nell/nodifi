<?php

namespace Tests\Unit\Models;

use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds\Liability as KindsLiability;
use Tests\TenantedTestCase;

/**
 * @group Models
 */
class LiabilityTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider creditCardProvider
     */
    public function it_identifies_credit_card(callable $kind, bool $assertion)
    {
        $this->assertSame($assertion, Liability::make(['kind_id' => $kind()])->isCreditCard());
    }

    public function creditCardProvider(): array
    {
        return [
            'Credit Card' => [fn () => KindsLiability::creditCard(), true],
            'Fuel Card' => [fn () => KindsLiability::fuelCard(), false],
            'Null' => [fn () => null, false],
        ];
    }
}
