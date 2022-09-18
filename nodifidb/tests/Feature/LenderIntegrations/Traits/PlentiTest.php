<?php

namespace Tests\Feature\Services;

use Tests\TenantedTestCase;
use Tests\Concerns\FactoryHelpers;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Carbon;
use App\Nodifi\Lenders\Traits\Plenti;
use App\Http\Helpers\LenderHelpers;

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
            "type" => "FullTime",
            "employer" => "Vianca`s Corporation",
            "industry" => "FinancialServices",
            "occupation" => "CabinCrew",
            "years" => 6,
            "months" => 11,
            "isCurrent" => true,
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
            "netLivingExpenses" => 1000.0,
            "netLivingExpensesFrequency" => "Monthly",
            "forseeRepaymentAbilityChange" => false,
            "foodAndGroceries" => [
              "amount" => 100.0,
              "frequency" => "Monthly",
            ],
            "utilities" => [
              "amount" => 100.0,
              "frequency" => "Monthly",
            ],
            "phoneAndInternet" => [
              "amount" => 100.0,
              "frequency" => "Monthly",
            ],
            "transport" => [
              "amount" => 100.0,
              "frequency" => "Monthly",
            ],
            "others" => [
              "amount" => 600.0,
              "frequency" => "Monthly",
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
    )
    {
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
            'No jobs' => [null, 'Not Gainfully Employed', false]
        ];
    }
    
    /** @test */
    public function it_can_set_the_debts_object_correctly()
    {
        $expected = [
            1 => [
              "type" => "CreditCard",
              "balance" => 10000,
              "payoffFullEveryMonth" => false,
              "limit" => 12345,
              "claimedLoanAmount" => 54321,
              "claimedMonthlyRepayment" => 4333.3333333333,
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
}
