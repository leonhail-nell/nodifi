<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Individual\Employment;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current\StandardEmployment as CurrentStandardEmployment;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Previous\StandardEmployment as PreviousStandardEmployment;
use App\Lenders\Integrations\FinanceOne\Enum\State;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class StandardEmploymentTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /**
     * @test
     *
     * @dataProvider employmentProvider
     */
    public function it_correctly_maps_standard_employment(
        string $incomeSituation,
        ?string $endDate,
        $class
    ) {
        $income = $this->application->incomes->first->isPAYGEmployment();
        $income->update(
            [
                'end_date' => $endDate,
                'income_situation' => $incomeSituation,
                'employer_name' => 'Test Company',
            ]
        );

        $this->assertMatchesJsonSnapshot($class::fromIncome($income)->toArray());
    }

    /**
     * @test
     *
     * @dataProvider employmentProvider
     */
    public function it_correctly_maps_income_that_has_address(
        string $incomeSituation,
        ?string $endDate,
        $class
    ) {
        $income = $this->application->incomes->first->isPAYGEmployment();
        $income->update(
            [
                'end_date' => $endDate,
                'income_situation' => $incomeSituation,
                'employer_name' => 'Test Company',
            ]
        );

        $standardEmployment = $class::fromIncome($income)->toArray();

        $this->assertArrayHasKey('address', $standardEmployment);

        $this->assertSame([
            'street' => '6 Halton St',
            'suburb' => 'Balcatta',
            'state' => State::wa(),
            'postcode' => '6021',
        ], $standardEmployment['address']);
    }

    /** @test */
    public function it_set_the_end_date_to_null_if_current_income()
    {
        $income = $this->application->incomes->first->isPAYGEmployment();
        $income->update(
            [
                'end_date' => '2012-01-01',
                'income_situation' => 'current',
            ]
        );

        $this->assertNull(CurrentStandardEmployment::fromIncome($income)->toArray()['endDate']);
    }

    /** @test */
    public function it_set_the_contact_to_null_if_no_employer_contact_phone()
    {
        $income = $this->application->incomes->first->isPAYGEmployment();
        $income->update(
            [
                'end_date' => '2012-01-01',
                'income_situation' => 'previous',
                'employment_contact_phone' => null,
                'contact_person_direct_mobile' => null,
            ]
        );

        $this->assertNull(CurrentStandardEmployment::fromIncome($income)->toArray()['contact']);
    }

    public function employmentProvider(): array
    {
        return [
            'Current Income' => ['current', null, CurrentStandardEmployment::class],
            'Previous Income' => ['previous', '2021-02-01', PreviousStandardEmployment::class],
        ];
    }
}
