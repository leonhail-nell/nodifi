<?php

namespace Tests\Unit\Enum\Lender;

use App\Nodifi\Enum\Values\Lookups\Plenti\DebtType;
use App\Nodifi\Enum\Values\Lookups\Plenti\EmploymentType;
use App\Nodifi\Enum\Values\Lookups\Plenti\FinanceType;
use App\Nodifi\Enum\Values\Lookups\Plenti\IncomeType;
use App\Nodifi\Enum\Values\Lookups\Plenti\MaritalStatus;
use App\Nodifi\Enum\Values\Lookups\Plenti\OwnershipStatus;
use App\Nodifi\Enum\Values\Lookups\Plenti\Provider;
use App\Nodifi\Enum\Values\Lookups\Plenti\Purpose;
use App\Nodifi\Enum\Values\Lookups\Plenti\SaleType;
use App\Nodifi\Enum\Values\Lookups\Plenti\State;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Enum\Phpunit\EnumAssertions;

#[Group('Lenders')]
class PlentiLookupTest extends Lookup
{
    public static function lenderLookupProvider(): array
    {
        return [
            'debt_type' => ['debt_type', DebtType::class],
            'employment_type' => ['employment_type', EmploymentType::class],
            'finance_type' => ['finance_type', FinanceType::class],
            'income_type' => ['income_type', IncomeType::class],
            'marital_status' => ['marital_status', MaritalStatus::class],
            'ownership_status' => ['ownership_status', OwnershipStatus::class],
            'provider' => ['provider', Provider::class],
            'purpose' => ['purpose', Purpose::class],
            'sale_type' => ['sale_type', SaleType::class],
            'state' => ['state', State::class],
        ];
    }

    #[DataProvider('lenderLookupProvider')]
    #[Test]
    public function it_maps_ownership_status(string $key, string $enum): void
    {
        foreach ($this->lookup($key) as $nodifi => $plenti) {
            EnumAssertions::assertSameEnum($enum::from($plenti), $enum::fromNodifi($nodifi));
        }
    }

    #[Test]
    public function it_handles_value_with_no_mapping(): void
    {
        $this->assertNull(FinanceType::fromNodifi('Pre-Approval'));
        $this->assertNull(FinanceType::fromNodifi('Purchase'));
        $this->assertNull(FinanceType::fromNodifi('Top up'));
        $this->assertNull(FinanceType::fromNodifi('Variation'));
    }

    #[Test]
    public function it_uses_correct_fallback_values(): void
    {
        EnumAssertions::assertSameEnumValue(IncomeType::fromNodifi('does not exist'), 'Other');
        EnumAssertions::assertSameEnumValue(MaritalStatus::fromNodifi('does not exist'), 'Other');
        EnumAssertions::assertSameEnumValue(Provider::fromNodifi('does not exist'), 'Other');
        EnumAssertions::assertSameEnumValue(Purpose::fromNodifi('does not exist'), 'Other');
    }
}
