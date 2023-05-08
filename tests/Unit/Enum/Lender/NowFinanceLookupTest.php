<?php

namespace Tests\Unit\Enum\Lender;

use App\Nodifi\Enum\Values\Lookups\NowFinance\BillingFrequency;
use Spatie\Enum\Phpunit\EnumAssertions;

/**
 * @group Lenders
 */
class NowFinanceLookupTest extends Lookup
{
    /**
     * @test
     *
     * @dataProvider lenderLookupProvider
     */
    public function it_maps_ownership_status(string $key, string $enum): void
    {
        foreach ($this->lookup($key) as $nodifi => $plenti) {
            EnumAssertions::assertSameEnum($enum::from($plenti), $enum::fromNodifi($nodifi));
        }
    }

    public function lenderLookupProvider(): array
    {
        return [
            'billing_frequency' => ['billing_frequency', BillingFrequency::class],
        ];
    }
}
