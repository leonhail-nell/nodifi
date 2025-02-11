<?php

namespace Tests\Unit\Enum\Lender;

use App\Nodifi\Enum\Values\Lookups\NowFinance\BillingFrequency;
use App\Nodifi\Enum\Values\Lookups\NowFinance\LoanPurpose;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Enum\Phpunit\EnumAssertions;

#[Group('Lenders')]
class NowFinanceLookupTest extends Lookup
{
    public static function lenderLookupProvider(): array
    {
        return [
            'billing_frequency' => ['billing_frequency', BillingFrequency::class],
            'loan_purpose' => ['loan_purpose', LoanPurpose::class],
        ];
    }

    #[DataProvider('lenderLookupProvider')]
    #[Test]
    public function it_maps_enum_values(string $key, string $enum): void
    {
        foreach ($this->lookup($key) as $nodifi => $plenti) {
            EnumAssertions::assertSameEnum($enum::from($plenti), $enum::fromNodifi($nodifi));
        }
    }
}
