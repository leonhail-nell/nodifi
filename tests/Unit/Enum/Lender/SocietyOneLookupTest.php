<?php

namespace Tests\Unit\Enum\Lender;

use App\Lenders\Integrations\SocietyOne\Enum\Lookups\DebtType;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\EmploymentType;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\Frequency;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\IncomeType;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\LoanType;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\MaritalStatus;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\Purpose;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\State;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\Term;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Enum\Phpunit\EnumAssertions;

#[Group('Lenders')]
class SocietyOneLookupTest extends Lookup
{
    public static function lenderLookupProvider(): array
    {
        return [
            'debt_type' => ['debt_type', DebtType::class],
            'employment_type' => ['employment_type', EmploymentType::class],
            'frequency' => ['frequency', Frequency::class],
            'income_type' => ['income_type', IncomeType::class],
            'loan_type' => ['loan_type', LoanType::class],
            'marital_status' => ['marital_status', MaritalStatus::class],
            'purpose' => ['purpose', Purpose::class],
            'state' => ['state', State::class],
            'term' => ['term', Term::class],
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
    public function it_uses_correct_fallback_values(): void
    {
        EnumAssertions::assertSameEnumValue(Frequency::fromNodifi('does not exist'), 'Monthly');
        EnumAssertions::assertSameEnumValue(IncomeType::fromNodifi('does not exist'), 'Other');
        EnumAssertions::assertSameEnumValue(MaritalStatus::fromNodifi('does not exist'), 'Single');
        EnumAssertions::assertSameEnumValue(Purpose::fromNodifi('does not exist'), 'Other purposes');
    }
}
