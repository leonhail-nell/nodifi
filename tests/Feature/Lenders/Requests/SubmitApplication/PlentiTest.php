<?php

namespace Tests\Feature\Lenders\Requests\SubmitApplication;

use App\Lenders\Integrations\Plenti\DataTransferObjects\Employment;
use App\Lenders\Integrations\Plenti\Requests\SubmitApplicationRequest;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\Lookups\Plenti\EmploymentType;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\State;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group SubmitApplication
 * @group SubmitApplicationRequests
 */
class PlentiTest extends TenantedTestCase
{
    use HasPayloads;
    use MatchesSnapshots;
    use MocksSnowflakes;

    protected function setUp(): void
    {
        $this->travelTo('2022-11-01');

        parent::setUp();

        $this->seed(SubmittableConsumerApplicationsTestSeeder::class);

        Storage::fake();
    }

    /** @test */
    public function it_builds_request_from_application_personal(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_asset(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application->getPrimaryPerson()->update([
            'number_of_dependants' => 12,
        ]);

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_employment(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);

        tap($application->getPrimaryPerson(), function (Person $person) {
            $person->incomes()->sync([]);
            $person->update([
                'number_of_dependants' => 2,
            ]);
        });

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_business(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application->businesses()->delete();

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_primary_business(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application->lenderSubmission->application->primaryBusiness()->delete();

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_previous_address(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application
            ->getPrimaryPerson()
            ->occupancies
            ->sortBy('start_date')
            ->firstWhere('occupancy_situation', '<>', 'Current')
            ->delete();

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_expenses(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application->expenses()->delete();

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_forsee_repayment(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application->getPrimaryPerson()->update([
            'lender_plenti_forsee_repayment' => 1,
        ]);

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_properties(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application->getPrimaryPerson()->occupancies->first->isCurrent()->update([
            'residential_situation' => (string) ResidentialSituation::renterAgent(),
        ]);

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_asset_previous_employment(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application
            ->getPrimaryPerson()
            ->incomes()
            ->firstWhere('income_situation', '=', 'Secondary')
            ->delete();

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_adds_submission_notes_to_an_application(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);

        $request = new SubmitApplicationRequest($application->lenderSubmission);

        $this->assertEquals('Factory consumer application', data_get($request->body()->all(), 'Application.termsAndConditions.additionalComments'));
    }

    /** @test */
    public function it_excludes_bank_account_if_bsb_is_not_provided_for_secured(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application->loan->update(['bank_bsb_number' => null, 'bank_account_number' => 'ABC123']);

        $request = new SubmitApplicationRequest($application->lenderSubmission);

        $this->assertEmpty(data_get($request->body()->all(), 'Application.bank.accountNumber'));
        $this->assertEmpty(data_get($request->body()->all(), 'Application.bank.bsb.inputString'));
    }

    /** @test */
    public function it_excludes_bank_account_if_bsb_is_not_provided_for_unsecured(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application->loan->update(['bank_bsb_number' => null, 'bank_account_number' => 'ABC123']);

        $request = new SubmitApplicationRequest($application->lenderSubmission);

        $this->assertEmpty('', data_get($request->body()->all(), 'Application.bank.accountNumber'));
        $this->assertEmpty('', data_get($request->body()->all(), 'Application.bank.bsb.inputString'));
    }

    /** @test */
    public function it_removes_the_bsb_if_it_is_000000()
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application->loan->update(['bank_bsb_number' => '000000', 'bank_account_number' => 'ABC123']);

        $request = new SubmitApplicationRequest($application->lenderSubmission);

        $this->assertEmpty('', data_get($request->body()->all(), 'Application.bank.accountNumber'));
        $this->assertEmpty('', data_get($request->body()->all(), 'Application.bank.bsb.inputString'));
    }

    /** @test */
    public function it_sets_the_bank_details_to_null_if_its_not_provided_for_secured(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application->loan->update(['bank_bsb_number' => null, 'bank_account_number' => null]);

        $request = new SubmitApplicationRequest($application->lenderSubmission);

        $this->assertNull(data_get($request->body()->all(), 'Application.bank'));
    }

    /** @test */
    public function it_sets_the_bank_details_to_null_if_its_not_provided_for_unsecured(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application->loan->update(['bank_bsb_number' => null, 'bank_account_number' => null]);

        $request = new SubmitApplicationRequest($application->lenderSubmission);

        $this->assertNull(data_get($request->body()->all(), 'Application.bank'));
    }

    /**
     * @test
     *
     * @dataProvider residentialSituationProvider
     */
    public function it_correctly_set_housing_ownership_status_with_no_mortgage_investment(
        callable $residentialSituation,
        string $expected
    ): void {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application->primaryApplicant()->liabilities()->delete();
        $application->primaryApplicant()->expenses()->delete();
        $application->primaryApplicant()->occupancies->first->isCurrent()->update([
            'residential_situation' => (string) $residentialSituation(),
        ]);

        $request = new SubmitApplicationRequest($application->lenderSubmission);

        $this->assertSame($expected, data_get($request->body()->all(), 'Application.housing.ownershipStatus'));
    }

    /**
     * @test
     *
     * @dataProvider residentialSituationWithInvestmentProvider
     */
    public function it_correctly_set_housing_ownership_status_with_mortgage_investment(
        callable $residentialSituation,
        string $expected
    ): void {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application->primaryApplicant()->liabilities()->delete();
        $application->primaryApplicant()->expenses()->delete();

        $application->primaryApplicant()->liabilities()->save(
            Liability::factory()->mortgageInvestment()->make()
        )->application()->associate($application);

        $application->primaryApplicant()->expenses()->save(
            Expense::factory()->mortgageInvestment()->make()
        )->application()->associate($application);

        $application->primaryApplicant()->occupancies->first->isCurrent()->update([
            'residential_situation' => (string) $residentialSituation(),
        ]);

        $request = new SubmitApplicationRequest($application->lenderSubmission);

        $this->assertSame($expected, data_get($request->body()->all(), 'Application.housing.ownershipStatus'));
    }

    /** @test */
    public function it_sets_correctly_primary_applicant_net_income(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application->businesses()->delete();
        $application->primaryApplicant()->incomes()->delete();

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->currentPaygEmployment()->make([
                'net_monthly_amount' => 12345,
            ])
        )->application()->associate($application)->save();

        $request = new SubmitApplicationRequest($application->lenderSubmission);

        $this->assertSame('12345', data_get($request->body()->all(), 'Application.income.netIncome'));
    }

    /** @test */
    public function it_sets_correctly_nbs_net_income(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application->businesses()->delete();
        $application->incomes()->delete();

        $application->parts->last()->forceFill([
            'kind_id' => (string) PartKind::nonBorrowingSpouse(),
            'priority' => 0,
        ])->save();

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->currentPaygEmployment()->make([
                'net_monthly_amount' => 12345,
            ])
        )->application()->associate($application)->save();

        $application->getNonBorrower()->incomes()->save(
            Income::factory()->currentPaygEmployment()->make([
                'net_monthly_amount' => 54321,
            ])
        )->application()->associate($application)->save();

        $request = new SubmitApplicationRequest($application->lenderSubmission);

        $this->assertSame('12345', data_get($request->body()->all(), 'Application.income.netIncome'));
        $this->assertSame('54321', data_get($request->body()->all(), 'Application.income.spouseNetIncome'));
    }

    /**
     * @test
     *
     * @dataProvider balloonDataProvider
     */
    public function it_correctly_sets_balloon_payment_percentage(
        int $termMonths,
        ?int $actualBalloon,
        int $loanAmount,
        int $expected
    ): void {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application->loan->update([
            'quoted_term_months' => $termMonths,
            'actual_balloon' => $actualBalloon,
            'actual_required_loan_amount' => $loanAmount,
        ]);

        $request = new SubmitApplicationRequest($application->lenderSubmission);

        $this->assertSame($expected, data_get($request->body()->all(), 'Application.balloonPayment.balloonPaymentPercentage'));
    }

    /** @test */
    public function it_builds_request_from_application_self_employed(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);

        $application->getPrimaryPerson()->incomes->first->isCurrent()->update([
            'employment_job_status' => 'Self-Employed - Sole-Trader',
        ]);

        $request = new SubmitApplicationRequest($application->lenderSubmission);

        $this->assertSame(
            (string) EmploymentType::selfEmployed(),
            data_get($request->body()->all(), 'Application.employment.0.type')
        );
    }

    /** @test */
    public function it_correctly_set_address_state_when_previous_address_country_is_outside_au(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application->primaryApplicant()->current_occupancy->address->update([
            'state' => (string) State::southAustralia(),
        ]);
        $application->primaryApplicant()->previous_occupancy->address->update([
            'country' => (string) Country::philippines(),
        ]);

        $request = new SubmitApplicationRequest($application->lenderSubmission);

        $this->assertSame('SA', data_get($request->body()->all(), 'Application.address.previousAddress.state'));
    }

    /**
     * @test
     *
     * @dataProvider yearsProvider
     */
    public function it_correctly_sets_employment_years_and_months(
        string $date,
        int $expectedYears,
        int $expectedMonths,
    ): void {
        Date::setTestNow('2023-09-25');

        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application->businesses()->delete();
        $application->primaryApplicant()->incomes()->delete();

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->currentPaygEmployment()->make([
                'start_date' => $date,
            ])
        )->application()->associate($application)->save();

        $employment = Employment::fromModel($application->primaryApplicant()->incomes->first());

        $this->assertSame($expectedYears, $employment->years);
        $this->assertSame($expectedMonths, $employment->months);
    }

    /**
     * @test
     *
     * @dataProvider residentialSituationNoMortgageProvider
     */
    public function it_omits_monthly_mortgage_when_no_mortgage(
        string $residentialSituation,
    ): void {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application->primaryApplicant()->liabilities()->delete();
        $application->primaryApplicant()->occupancies->first->isCurrent()->update([
            'residential_situation' => (string) ResidentialSituation::$residentialSituation(),
        ]);

        $body = SubmitApplicationRequest::make($application->lenderSubmission)->body()->get('Application');

        $this->assertArrayHasKey('monthlyRent', $body['housing']);
        $this->assertArrayNotHasKey('propertyValue', $body['housing']);
        $this->assertArrayNotHasKey('monthlyMortgage', $body['housing']);
        $this->assertArrayNotHasKey('mortgageBalance', $body['housing']);
    }

    /** @test */
    public function it_omits_monthly_mortgage_and_monthly_rent_when_residential_situation_is_living_with_parents(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application->primaryApplicant()->occupancies->first->isCurrent()->update([
            'residential_situation' => (string) ResidentialSituation::livingWithParents(),
        ]);

        $body = SubmitApplicationRequest::make($application->lenderSubmission)->body()->get('Application');

        $this->assertArrayNotHasKey('monthlyRent', $body['housing']);
        $this->assertArrayNotHasKey('propertyValue', $body['housing']);
        $this->assertArrayNotHasKey('monthlyMortgage', $body['housing']);
        $this->assertArrayNotHasKey('mortgageBalance', $body['housing']);
    }

    /**
     * @test
     *
     * @dataProvider applicantMaritalStatusProvider
     */
    public function it_correctly_sets_spouse_income_based_on_marital_status(
        string $maritalStatus,
        string $value
    ): void {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application->getPrimaryPerson()->update([
            'marital_status' => MaritalStatus::$maritalStatus(),
        ]);

        $application->getPrimaryPerson()->incomes()->delete();
        $application->getPrimaryPerson()->incomes()->save(
            Income::factory()->currentPaygEmployment()->make([
                'lender' => [
                    'plenti' => [
                        'partnerIncome' => $value,
                    ],
                ],
            ])
        )->application()->associate($application)->save();

        $request = new SubmitApplicationRequest($application->lenderSubmission);

        $this->assertSame($value, data_get($request->body()->all(), 'Application.income.spouseNetIncome'));
    }

    private function requestFromApplication(Application $application)
    {
        $request = new SubmitApplicationRequest($application->lenderSubmission);

        $this->assertMatchesJsonSnapshot($request->body()->all());
    }

    public function residentialSituationProvider(): iterable
    {
        yield 'Mortgage Owner Occupied' => [
            fn () => ResidentialSituation::mortgageOwnerOccupied(),
            'OwnAHomeWithMortgage',
        ];

        yield 'Own Outright' => [
            fn () => ResidentialSituation::ownOutright(),
            'OwnAHomeWithoutMortgage',
        ];

        yield 'Renter - Agent' => [
            fn () => ResidentialSituation::renterAgent(),
            'TenantWithoutMortgage',
        ];

        yield 'Renter - Private' => [
            fn () => ResidentialSituation::renterPrivate(),
            'TenantWithoutMortgage',
        ];

        yield 'Employer Provided' => [
            fn () => ResidentialSituation::employerProvided(),
            'TenantWithoutMortgage',
        ];

        yield 'Living With Parents' => [
            fn () => ResidentialSituation::livingWithParents(),
            'LivingWithParents',
        ];

        yield 'Boarder' => [
            fn () => ResidentialSituation::boarder(),
            'Boarder',
        ];
    }

    public function residentialSituationWithInvestmentProvider(): iterable
    {
        yield 'Mortgage Owner Occupied' => [
            fn () => ResidentialSituation::mortgageOwnerOccupied(),
            'OwnAHomeWithMortgage',
        ];

        yield 'Own Outright' => [
            fn () => ResidentialSituation::ownOutright(),
            'OwnAHomeWithoutMortgage',
        ];

        yield 'Renter - Agent' => [
            fn () => ResidentialSituation::renterAgent(),
            'TenantWithMortgage',
        ];

        yield 'Renter - Private' => [
            fn () => ResidentialSituation::renterPrivate(),
            'TenantWithMortgage',
        ];

        yield 'Employer Provided' => [
            fn () => ResidentialSituation::employerProvided(),
            'TenantWithMortgage',
        ];

        yield 'Living With Parents' => [
            fn () => ResidentialSituation::livingWithParents(),
            'TenantWithMortgage',
        ];

        yield 'Boarder' => [
            fn () => ResidentialSituation::boarder(),
            'TenantWithMortgage',
        ];
    }

    public function balloonDataProvider(): iterable
    {
        yield 'Loan term 36 mos and balloon < 50' => [36, 5000, 10000, 50];

        yield 'Loan term != 36 mos' => [48, 5000, 10000, 35];

        yield 'Defaults to 35% if Balloon equal to 0' => [48, 0, 10000, 35];

        yield 'Defaults to 35% if Balloon is null' => [48, null, 10000, 35];

        yield 'Defaults to 35% if Balloon > 50' => [60, 10000, 20000, 35];
    }

    public function yearsProvider(): iterable
    {
        yield '< 25 years' => ['2015-03-01', 8, 6];

        yield 'exactly 25 years' => ['1998-09-25', 24, 11];

        yield '> 25 years' => ['1997-03-01', 24, 11];
    }

    public function residentialSituationNoMortgageProvider(): iterable
    {
        yield 'Renter - Agent' => ['renterAgent'];

        yield 'Renter - Private' => ['renterPrivate'];

        yield 'Employer Provided' => ['employerProvided'];

        yield 'Boarder' => ['boarder'];
    }

    public function applicantMaritalStatusProvider(): iterable
    {
        yield 'Single' => ['Single', '0'];

        yield 'Married' => ['Married', '100'];

        yield 'De Facto' => ['DeFacto', '100'];
    }
}
