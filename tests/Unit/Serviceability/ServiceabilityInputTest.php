<?php

namespace Tests\Unit\Serviceability;

use App\Nodifi\Money\Money;
use App\Nodifi\Serviceability\DataTransferObjects\ServiceabilityInput;
use Tests\TestCase;

/**
 * @group Serviceability
 */
class ServiceabilityInputTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider totalMonthlyIncomeProvider
     */
    public function it_calculates_total_net_monthly_income(array $incomes, Money $total): void
    {
        $inputs = $this->serviceabilityInput($incomes);

        $this->assertEquals($total, $inputs->totalNetMonthlyIncome());
    }

    /** @test */
    public function it_calculates_credit_card_expense(): void
    {
        $inputs = $this->serviceabilityInput();

        $this->assertEquals(Money::make(400), $inputs->creditCardExpense());
    }

    /** @test */
    public function it_calculates_non_borrowing_spouse_income_split(): void
    {
        $inputs = $this->serviceabilityInput([
            'netMonthlyTotalIncomePrimaryApplicant' => 10_000,
            'netMonthlyTotalIncomeNonBorrowingSpouse' => 4_000,
        ]);

        $this->assertSame(0.4, $inputs->nonBorrowingSpouseIncomeSplit());
    }

    /** @test */
    public function it_calculates_non_borrowing_spouse_income_split_on_decimal(): void
    {
        $inputs = $this->serviceabilityInput([
            'netMonthlyTotalIncomePrimaryApplicant' => 10_000.50,
            'netMonthlyTotalIncomeNonBorrowingSpouse' => 4_000.50,
        ]);

        $this->assertSame(0.4, $inputs->nonBorrowingSpouseIncomeSplit());
    }

    /**
     * @test
     *
     * @dataProvider hemsProportionateIncomeProvider
     */
    public function it_calculates_hems_proportionate_income_split(array $inputs, float $split): void
    {
        $inputs = $this->serviceabilityInput($inputs);

        $this->assertSame($split, $inputs->hemsProportionateSplitApplicable());
    }

    /**
     * @test
     *
     * @dataProvider usedIncomeProvider
     */
    public function it_calculates_used_income(array $inputs, Money $usedIncome): void
    {
        $inputs = $this->serviceabilityInput($inputs);

        $this->assertEquals($usedIncome, $inputs->usedIncome());
    }

    /**
     * @test
     *
     * @dataProvider hasNonBorrowingSpouseProvider
     */
    public function it_determines_if_applicant_has_non_borrowing_spouse(array $inputs, bool $hasNonBorrowingSpouse): void
    {
        $inputs = $this->serviceabilityInput($inputs);

        $this->assertSame($hasNonBorrowingSpouse, $inputs->hasNonBorrowingSpouse());
    }

    /**
     * @test
     *
     * @dataProvider hemsReferenceProvider
     */
    public function it_determines_hems_reference(array $inputs, string $hemsReference): void
    {
        $inputs = $this->serviceabilityInput($inputs);

        $this->assertSame($hemsReference, $inputs->hemsReference());
    }

    /**
     * @test
     *
     * @dataProvider nonBorrowingSpouseIncomeProvider
     */
    public function it_determines_if_non_borrowing_spouse_income_is_entered(
        array $inputs,
        ?bool $nonBorrowingSpouseIncomeEntered,
    ): void {
        $inputs = $this->serviceabilityInput($inputs);

        $this->assertSame($nonBorrowingSpouseIncomeEntered, $inputs->nonBorrowingSpouseIncomeEntered());
    }

    public static function totalMonthlyIncomeProvider(): iterable
    {
        yield 'Single applicant' => [
            [
                'netMonthlyTotalIncomePrimaryApplicant' => 10_000,
                'netMonthlyTotalIncomeSecondaryApplicant' => 0,
                'netMonthlyTotalIncomeNonBorrowingSpouse' => 0,
            ],
            Money::make(10_000),
        ];

        yield 'Joint applicants' => [
            [
                'netMonthlyTotalIncomePrimaryApplicant' => 10_000,
                'netMonthlyTotalIncomeSecondaryApplicant' => 10_000,
                'netMonthlyTotalIncomeNonBorrowingSpouse' => 0,
            ],
            Money::make(20_000),
        ];

        yield 'Non-borrowing spouse' => [
            [
                'netMonthlyTotalIncomePrimaryApplicant' => 10_000,
                'netMonthlyTotalIncomeSecondaryApplicant' => 0,
                'netMonthlyTotalIncomeNonBorrowingSpouse' => 5_000,
            ],
            Money::make(15_000),
        ];
    }

    public static function hemsProportionateIncomeProvider(): iterable
    {
        yield 'Single applicant' => [
            [
                'netMonthlyTotalIncomePrimaryApplicant' => 10_000,
                'netMonthlyTotalIncomeSecondaryApplicant' => 0,
                'netMonthlyTotalIncomeNonBorrowingSpouse' => 0,
            ],
            1.0,
        ];

        yield 'Non-borrowing spouse - less' => [
            [
                'netMonthlyTotalIncomePrimaryApplicant' => 10_000,
                'netMonthlyTotalIncomeSecondaryApplicant' => 0,
                'netMonthlyTotalIncomeNonBorrowingSpouse' => 4_000,
            ],
            0.6,
        ];

        yield 'Non-borrowing spouse - equals' => [
            [
                'netMonthlyTotalIncomePrimaryApplicant' => 10_000,
                'netMonthlyTotalIncomeSecondaryApplicant' => 0,
                'netMonthlyTotalIncomeNonBorrowingSpouse' => 10_000,
            ],
            0.5,
        ];

        yield 'Non-borrowing spouse - exceeds' => [
            [
                'netMonthlyTotalIncomePrimaryApplicant' => 10_000,
                'netMonthlyTotalIncomeSecondaryApplicant' => 0,
                'netMonthlyTotalIncomeNonBorrowingSpouse' => 15_000,
            ],
            0.5,
        ];
    }

    public static function usedIncomeProvider(): iterable
    {
        yield 'Single applicant' => [
            [
                'netMonthlyTotalIncomePrimaryApplicant' => 10_000,
                'netMonthlyTotalIncomeSecondaryApplicant' => 0,
                'netMonthlyTotalIncomeNonBorrowingSpouse' => 0,
            ],
            Money::make(10_000),
        ];

        yield 'Joint applicant' => [
            [
                'netMonthlyTotalIncomePrimaryApplicant' => 10_000,
                'netMonthlyTotalIncomeSecondaryApplicant' => 5_000,
                'netMonthlyTotalIncomeNonBorrowingSpouse' => 0,
            ],
            Money::make(15_000),
        ];

        yield 'Non-borrowing spouse' => [
            [
                'netMonthlyTotalIncomePrimaryApplicant' => 10_000,
                'netMonthlyTotalIncomeSecondaryApplicant' => 0,
                'netMonthlyTotalIncomeNonBorrowingSpouse' => 4_000,
            ],
            Money::make(12_400),
        ];
    }

    public static function hasNonBorrowingSpouseProvider(): iterable
    {
        yield 'Single applicant' => [
            [
                'relationshipStatus' => 'Single',
                'applicants' => 1,
            ],
            false,
        ];

        yield 'Joint applicant' => [
            [
                'relationshipStatus' => 'Partnered',
                'applicants' => 2,
            ],
            false,
        ];

        yield 'Non-borrowing spouse' => [
            [
                'relationshipStatus' => 'Partnered',
                'applicants' => 1,
            ],
            true,
        ];
    }

    public static function nonBorrowingSpouseIncomeProvider(): iterable
    {
        yield 'Single applicant' => [
            [
                'relationshipStatus' => 'Single',
                'applicants' => 1,
            ],
            null,
        ];

        yield 'Joint applicant' => [
            [
                'relationshipStatus' => 'Partnered',
                'applicants' => 2,
            ],
            null,
        ];

        yield 'Non-borrowing spouse - not set' => [
            [
                'relationshipStatus' => 'Partnered',
                'applicants' => 1,
                'netMonthlyTotalIncomeNonBorrowingSpouse' => 0,
            ],
            false,
        ];

        yield 'Non-borrowing spouse - set' => [
            [
                'relationshipStatus' => 'Partnered',
                'applicants' => 1,
                'netMonthlyTotalIncomeNonBorrowingSpouse' => 400_000,
            ],
            true,
        ];
    }

    public static function hemsReferenceProvider(): iterable
    {
        yield 'Single with no dependants' => [
            [
                'relationshipStatus' => 'Single',
                'dependantCount' => 0,
            ],
            'S0',
        ];

        yield 'Single with two dependants' => [
            [
                'relationshipStatus' => 'Single',
                'dependantCount' => 2,
            ],
            'S2',
        ];

        yield 'Partnered with no dependants' => [
            [
                'relationshipStatus' => 'Partnered',
                'dependantCount' => 0,
            ],
            'P0',
        ];

        yield 'Partnered with two dependants' => [
            [
                'relationshipStatus' => 'Partnered',
                'dependantCount' => 2,
            ],
            'P2',
        ];
    }

    protected function serviceabilityInput(array $inputs = []): ServiceabilityInput
    {
        return ServiceabilityInput::make(array_merge([
            'accommodationExpense' => 4_000,
            'creditCardLimit' => 10_000,
            'dependantCount' => 2,
            'generalLivingDeclared' => 2_000,
            'netMonthlyTotalIncomeNonBorrowingSpouse' => 4_000,
            'netMonthlyTotalIncomePrimaryApplicant' => 10_000,
            'newCommitmentMonthlyPayment' => 2_000,
            'ownerOccupiedMortgageBalance' => 600_000,
            'relationshipStatus' => 'Partnered',
            'residentialStatus' => 'Mortgage - Owner Occupied',
            'state' => 'SA',
        ], $inputs));
    }
}
