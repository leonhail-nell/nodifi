<?php

namespace Tests\Feature\LenderIntegrations\Traits;

use App\Http\Helpers\LenderHelpers;
use App\Nodifi\Lenders\Traits\Plenti;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class PlentiTest extends TenantedTestCase
{
    use Plenti;

    /** @test */
    public function it_can_set_the_finance_employment_correctly()
    {
        Date::setTestNow('2022-09-18');
        $expected = [
            'type' => 'FullTime',
            'employer' => 'Vianca`s Corporation',
            'industry' => 'FinancialServices',
            'occupation' => 'CabinCrew',
            'years' => 6,
            'months' => 11,
            'isCurrent' => true,
        ];

        $enums = LenderHelpers::getEnumValues('Plenti');
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();
        $person = $application->getPrimaryPerson();
        $income = $this->getCurrentIncome($person->incomes);

        $this->assertEqualsCanonicalizing($expected, $this->mapEmployment($income, $person, $enums));
    }

    /** @test */
    public function it_can_get_the_nearest_acceptable_years_correctly()
    {
        Date::setTestNow('2022-09-18');
        $start_date = Carbon::parse('2016-01-08');

        $this->assertSame(5, $this->getYearsResidency($start_date, Date::now()));
    }

    /** @test */
    public function it_can_set_the_expenses_object_correctly()
    {
        $expected = [
            'netLivingExpenses' => 1000.0,
            'netLivingExpensesFrequency' => 'Monthly',
            'forseeRepaymentAbilityChange' => false,
            'foodAndGroceries' => [
              'amount' => 100.0,
              'frequency' => 'Monthly',
            ],
            'utilities' => [
              'amount' => 100.0,
              'frequency' => 'Monthly',
            ],
            'phoneAndInternet' => [
              'amount' => 100.0,
              'frequency' => 'Monthly',
            ],
            'transport' => [
              'amount' => 100.0,
              'frequency' => 'Monthly',
            ],
            'others' => [
              'amount' => 600.0,
              'frequency' => 'Monthly',
            ],
        ];

        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();

        $this->assertEqualsCanonicalizing($expected, $this->getExpenses($application));
    }

    /**
     * @test
     * @dataProvider employerNameProvider
     */
    public function it_can_set_the_employment_employer_name_correctly(
        string $appType,
        string $primaryApplicant,
        string $expected
    ) {
        $enums = LenderHelpers::getEnumValues('Plenti');
        $application = FactoryHelpers::factory('applications')->state($appType)->create();
        $person = $application->getPrimaryPerson();
        $income = $this->getCurrentIncome($application->{$primaryApplicant}()->incomes);

        $employment = $this->mapEmployment($income, $person, $enums);

        $this->assertSame($expected, data_get($employment, 'employer'));
    }

    public function employerNameProvider(): iterable
    {
        return [
            'Primary Person' => ['consumer-individual', 'primaryApplicant', 'Vianca`s Corporation'],
            'Primary Business' => ['commercial-entity', 'primaryBusiness', 'Vianca`s Corporation For Company'],
        ];
    }

    /**
     * @test
     * @dataProvider employmentJobStatusProvider
     */
    public function it_can_set_the_employment_job_status_correctly(
        ?string $jobStatus,
        string $expected,
        bool $hasPrimaryPerson
    ) {
        $application = FactoryHelpers::factory('applications')->state('commercial-entity')->create();
        $person = ($hasPrimaryPerson) ? $application->getPrimaryPerson() : null;

        $this->assertSame($expected, $this->employmentJobStatusMapping($person, $jobStatus));
    }

    public function employmentJobStatusProvider(): iterable
    {
        return [
            'Full-Time' => ['Full-Time', 'Full-Time', true],
            'Part-Time' => ['Part-Time', 'Part-Time', true],
            'Empty' => [null, 'Self-Employed - Company', true],
            'No jobs' => [null, 'Not Gainfully Employed', false],
        ];
    }

    /** @test */
    public function it_can_set_the_debts_object_correctly()
    {
        $expected = [
            1 => [
              'type' => 'CreditCard',
              'balance' => 10000,
              'payoffFullEveryMonth' => false,
              'limit' => 12345,
              'claimedLoanAmount' => 54321,
              'claimedMonthlyRepayment' => 4333.3333333333,
            ],
        ];

        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();
        $enums = LenderHelpers::getEnumValues('Plenti');
        $person = $application->getPrimaryPerson();

        $this->assertEqualsCanonicalizing($expected, $this->mapDebts($person->liabilities, $enums));
    }

    /**
     * @test
     * @dataProvider loanTermProvider
     */
    public function it_can_convert_the_loan_term_into_the_acceptable_years(int $termInMonths, string $expected)
    {
        $this->assertSame($expected, $this->getRequestedTerm($termInMonths));
    }

    public function loanTermProvider(): iterable
    {
        return [
            '36 months' => [48, '3 Years'],
            '60 months' => [60, '5 Years'],
            '72 months' => [72, '5 Years'],
            '84 months' => [84, '7 Years'],
            '12 months' => [12, '0 Years'],
        ];
    }

    /**
     * @test
     * @dataProvider numberOfDependantsProvider
     */
    public function it_can_get_the_number_of_dependants_correctly(int $dependants, int $expected)
    {
        $this->assertEquals($expected, $this->mapNumberOfDependants($dependants));
    }

    public function numberOfDependantsProvider(): iterable
    {
        return [
            '2 dependants' => [2, 2],
            '5 dependants' => [5, 5],
            '10 dependants' => [10, 10],
            'more than 10 dependants' => [20, 10],
        ];
    }

    /**
     * @test
     * @dataProvider netMonthlyAmountProvider
     */
    public function it_can_get_the_net_monthly_amount_correctly(string $appType, float $expectedAmount)
    {
        $application = FactoryHelpers::factory('applications')->state($appType)->create();

        $this->assertEquals($expectedAmount, $this->netMonthlyAmountMapping($application));
    }

    public function netMonthlyAmountProvider(): iterable
    {
        return [
            'Primary Person' => ['consumer-individual', 12345.0],
            'Primary Business' => ['commercial-entity', 119442.0],
        ];
    }

    /**
     * @test
     * @dataProvider grossAnnualIncomeProvider
     */
    public function it_can_get_the_gross_annual_income_correctly(string $appType, float $expectedAmount)
    {
        $application = FactoryHelpers::factory('applications')->state($appType)->create();

        $this->assertEquals($expectedAmount, $this->grossAnnualIncomeMapping($application));
    }

    public function grossAnnualIncomeProvider(): iterable
    {
        return [
            'Primary Person' => ['consumer-individual', 54321.0],
            'Primary Business' => ['commercial-entity', 678910.0],
        ];
    }
}
