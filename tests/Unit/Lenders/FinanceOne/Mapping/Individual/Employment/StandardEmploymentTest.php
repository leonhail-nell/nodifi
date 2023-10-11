<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Individual\Employment;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current\StandardEmployment as CurrentStandardEmployment;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Previous\StandardEmployment as PreviousStandardEmployment;
use App\Lenders\Integrations\FinanceOne\Enum\State;
use Illuminate\Validation\ValidationException;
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

    /**
     * @test
     *
     * @dataProvider employmentProvider
     */
    public function it_set_the_contact_correctly(
        string $incomeSituation,
        ?string $endDate,
        $class
    ) {
        $income = $this->application->incomes->first->isPAYGEmployment();

        $this->assertNotNull($class::fromIncome($income)->toArray()['contact']);
        $this->assertNotNull($class::fromIncome($income)->toArray()['contact']['phone']);
    }

    /**
     * @test
     *
     * @dataProvider employmentProvider
     */
    public function it_returns_error_if_contact_phone_null(
        string $incomeSituation,
        ?string $endDate,
        $class
    ) {
        $this->expectException(ValidationException::class);

        $income = $this->application->incomes->first->isPAYGEmployment();
        $income->update(
            [
                'employment_contact_phone' => null,
                'contact_person_direct_mobile' => null,
            ]
        );

        $class::fromIncome($income)->toArray();

        $this->expectExceptionMessage('The phone field must have a value');
    }

    public function employmentProvider(): array
    {
        return [
            'Current Income' => ['current', null, CurrentStandardEmployment::class],
            'Previous Income' => ['previous', '2021-02-01', PreviousStandardEmployment::class],
        ];
    }
}
