<?php

namespace Tests\Unit\Enum\Lender;

use App\Nodifi\Enum\Values\Lookups\SocietyOne\DebtType;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\EmploymentType;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\Frequency;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\IncomeType;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\LoanType;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\MaritalStatus;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\Purpose;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\State;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\Term;
use Spatie\Enum\Phpunit\EnumAssertions;

/**
 * @group Lenders
 */
class SocietyOneLookupTest extends LookupTest
{
    /**
     * @test
     *
     * @dataProvider lenderLookupProvider
     */
    public function it_maps_ownership_status(string $key, string $enum)
    {
        foreach ($this->lookup($key) as $nodifi => $plenti) {
            EnumAssertions::assertSameEnum($enum::from($plenti), $enum::fromNodifi($nodifi));
        }
    }

    /** @test */
    public function it_uses_correct_fallback_values()
    {
        EnumAssertions::assertSameEnumValue(Frequency::fromNodifi('does not exist'), 'Monthly');
        EnumAssertions::assertSameEnumValue(IncomeType::fromNodifi('does not exist'), 'Other');
        EnumAssertions::assertSameEnumValue(MaritalStatus::fromNodifi('does not exist'), 'Single');
        EnumAssertions::assertSameEnumValue(Purpose::fromNodifi('does not exist'), 'Other purposes');
    }

    public function lenderLookupProvider(): array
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
}
