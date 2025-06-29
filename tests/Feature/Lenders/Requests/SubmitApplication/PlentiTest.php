<?php

declare(strict_types=1);

use App\Lenders\Integrations\Plenti\DataTransferObjects\Employment;
use App\Lenders\Integrations\Plenti\Requests\SubmitApplicationRequest;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\Lookups\Plenti\EmploymentType;
use App\Nodifi\Enum\Values\Lookups\Plenti\FinanceType;
use App\Nodifi\Enum\Values\Lookups\Plenti\SaleType;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\State;
use Database\Seeders\Tests\Applications\Consumer\PlentiSeeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    HasPayloads::class,
    MocksSnowflakes::class,
)->group('Lenders', 'SubmitApplication', 'SubmitApplicationRequests');

beforeEach(function () {
    $this->travelTo('2022-11-01');

    $this->seed(PlentiSeeder::class);

    Storage::fake();
});

it('builds request from application personal', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_UNSECURED_PLENTI);

    plentiRequestFromApplication($application);
});

it('builds request from application asset', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_SECURED_PLENTI);
    $application->getPrimaryPerson()->update([
        'number_of_dependants' => 12,
    ]);

    plentiRequestFromApplication($application);
});

it('builds request from application personal no employment', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_UNSECURED_PLENTI);

    tap($application->getPrimaryPerson(), function (Person $person) {
        $person->incomes()->sync([]);
        $person->update([
            'number_of_dependants' => 2,
        ]);
    });

    plentiRequestFromApplication($application);
});

it('builds request from application personal no business', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_UNSECURED_PLENTI);
    $application->businesses()->delete();

    plentiRequestFromApplication($application);
});

it('builds request from application personal no primary business', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_UNSECURED_PLENTI);
    $application->lenderSubmission->application->primaryBusiness()->delete();

    plentiRequestFromApplication($application);
});

it('builds request from application personal no previous address', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_UNSECURED_PLENTI);
    $application
        ->getPrimaryPerson()
        ->occupancies
        ->sortBy('start_date')
        ->firstWhere('occupancy_situation', '<>', 'Current')
        ->delete();

    plentiRequestFromApplication($application);
});

it('builds request from application personal no expenses', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_UNSECURED_PLENTI);
    $application->expenses->first->isLivingExpenses()->livingExpenses()->delete();
    $application->expenses()->delete();

    plentiRequestFromApplication($application);
});

it('builds request from application personal forsee repayment', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_UNSECURED_PLENTI);
    $application->getPrimaryPerson()->update([
        'lender_plenti_forsee_repayment' => 1,
    ]);

    plentiRequestFromApplication($application);
});

it('builds request from application personal no properties', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_UNSECURED_PLENTI);
    $application->getPrimaryPerson()->occupancies->first->isCurrent()->update([
        'residential_situation' => (string) ResidentialSituation::renterAgent(),
    ]);

    plentiRequestFromApplication($application);
});

it('builds request from application asset previous employment', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_SECURED_PLENTI);
    $application
        ->getPrimaryPerson()
        ->incomes()
        ->firstWhere('income_situation', '=', 'Secondary')
        ->delete();

    plentiRequestFromApplication($application);
});

it('adds submission notes to an application', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_UNSECURED_PLENTI);

    $request = new SubmitApplicationRequest($application->lenderSubmission);

    $this->assertEquals('Factory consumer application', data_get($request->body()->all(), 'Application.termsAndConditions.additionalComments'));
});

it('excludes bank account if bsb is not provided for secured', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_SECURED_PLENTI);
    $application->loan->update(['bank_bsb_number' => null, 'bank_account_number' => 'ABC123']);

    $request = new SubmitApplicationRequest($application->lenderSubmission);

    $this->assertEmpty(data_get($request->body()->all(), 'Application.bank.accountNumber'));
    $this->assertEmpty(data_get($request->body()->all(), 'Application.bank.bsb.inputString'));
});

it('excludes bank account if bsb is not provided for unsecured', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_UNSECURED_PLENTI);
    $application->loan->update(['bank_bsb_number' => null, 'bank_account_number' => 'ABC123']);

    $request = new SubmitApplicationRequest($application->lenderSubmission);

    $this->assertEmpty('', data_get($request->body()->all(), 'Application.bank.accountNumber'));
    $this->assertEmpty('', data_get($request->body()->all(), 'Application.bank.bsb.inputString'));
});

it('removes the bsb if it is 000000', function () {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_UNSECURED_PLENTI);
    $application->loan->update(['bank_bsb_number' => '000000', 'bank_account_number' => 'ABC123']);

    $request = new SubmitApplicationRequest($application->lenderSubmission);

    $this->assertEmpty('', data_get($request->body()->all(), 'Application.bank.accountNumber'));
    $this->assertEmpty('', data_get($request->body()->all(), 'Application.bank.bsb.inputString'));
});

it('sets the bank details to null if its not provided for secured', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_SECURED_PLENTI);
    $application->loan->update(['bank_bsb_number' => null, 'bank_account_number' => null]);

    $request = new SubmitApplicationRequest($application->lenderSubmission);

    $this->assertNull(data_get($request->body()->all(), 'Application.bank'));
});

it('sets the bank details to null if its not provided for unsecured', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_UNSECURED_PLENTI);
    $application->loan->update(['bank_bsb_number' => null, 'bank_account_number' => null]);

    $request = new SubmitApplicationRequest($application->lenderSubmission);

    $this->assertNull(data_get($request->body()->all(), 'Application.bank'));
});

it('correctly set housing ownership status with no mortgage investment', function (
    callable $residentialSituation,
    string $expected,
): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_SECURED_PLENTI);
    $application->primaryApplicant()->liabilities()->delete();
    $application->expenses->first->isLivingExpenses()->livingExpenses()->delete();
    $application->primaryApplicant()->expenses()->delete();
    $application->primaryApplicant()->occupancies->first->isCurrent()->update([
        'residential_situation' => (string) $residentialSituation(),
    ]);

    $request = new SubmitApplicationRequest($application->lenderSubmission);

    $this->assertSame($expected, data_get($request->body()->all(), 'Application.housing.ownershipStatus'));
})->with('residentialSituationProvider');

it('correctly set housing ownership status with mortgage investment', function (
    callable $residentialSituation,
    string $expected,
): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_SECURED_PLENTI);
    $application->primaryApplicant()->liabilities()->delete();
    $application->expenses->first->isLivingExpenses()->livingExpenses()->delete();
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
})->with('residentialSituationWithInvestmentProvider');

it('sets correctly primary applicant net income', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_SECURED_PLENTI);
    $application->businesses()->delete();
    $application->primaryApplicant()->incomes()->delete();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentPaygEmployment()->make([
            'net_monthly_amount' => 12345,
        ])
    )->application()->associate($application)->save();

    $request = new SubmitApplicationRequest($application->lenderSubmission);

    $this->assertSame('12345', data_get($request->body()->all(), 'Application.income.netIncome'));
});

it('sets correctly nbs net income', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_SECURED_PLENTI);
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
});

it('correctly sets balloon payment percentage', function (
    int $termMonths,
    ?int $actualBalloon,
    int $loanAmount,
    int $expected,
): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_SECURED_PLENTI);
    $application->loan->update([
        'actual_term_months' => $termMonths,
        'actual_balloon' => $actualBalloon,
        'actual_required_loan_amount' => $loanAmount,
    ]);

    $request = new SubmitApplicationRequest($application->lenderSubmission);

    $this->assertSame($expected, data_get($request->body()->all(), 'Application.balloonPayment.balloonPaymentPercentage'));
})->with('balloonDataProvider');

it('excludes balloon payment when balloon is equal to 0 and application is secured', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_SECURED_PLENTI);
    $application->loan->update([
        'actual_term_months' => 60,
        'actual_balloon' => 0,
        'actual_required_loan_amount' => 50000,
    ]);

    $request = new SubmitApplicationRequest($application->lenderSubmission);

    expect(Arr::exists($request->body()->all()['Application'], 'balloonPayment'))->toBeFalse();
});

it('builds request from application self employed', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_UNSECURED_PLENTI);

    $application->getPrimaryPerson()->incomes->first->isCurrent()->update([
        'employment_job_status' => 'Self-Employed - Sole-Trader',
    ]);

    $request = new SubmitApplicationRequest($application->lenderSubmission);

    $this->assertSame(
        (string) EmploymentType::selfEmployed(),
        data_get($request->body()->all(), 'Application.employment.0.type')
    );
});

it('correctly set address state when previous address country is outside au', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_SECURED_PLENTI);
    $application->primaryApplicant()->current_occupancy->address->update([
        'state' => (string) State::southAustralia(),
    ]);
    $application->primaryApplicant()->previous_occupancy->address->update([
        'country' => (string) Country::philippines(),
    ]);

    $request = new SubmitApplicationRequest($application->lenderSubmission);

    $this->assertSame('SA', data_get($request->body()->all(), 'Application.address.previousAddress.state'));
});

it('correctly sets employment years and months', function (
    string $date,
    int $expectedYears,
    int $expectedMonths,
): void {
    Date::setTestNow('2023-09-25');

    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_SECURED_PLENTI);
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
})->with('yearsProvider');

it('omits monthly mortgage when no mortgage', function (
    string $residentialSituation,
): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_SECURED_PLENTI);
    $application->primaryApplicant()->liabilities()->delete();
    $application->primaryApplicant()->occupancies->first->isCurrent()->update([
        'residential_situation' => (string) ResidentialSituation::$residentialSituation(),
    ]);

    $body = SubmitApplicationRequest::make($application->lenderSubmission)->body()->get('Application');

    $this->assertArrayHasKey('monthlyRent', $body['housing']);
    $this->assertArrayNotHasKey('propertyValue', $body['housing']);
    $this->assertArrayNotHasKey('monthlyMortgage', $body['housing']);
    $this->assertArrayNotHasKey('mortgageBalance', $body['housing']);
})->with('residentialSituationNoMortgageProvider');

it('omits monthly mortgage and monthly rent when residential situation is living with parents', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_SECURED_PLENTI);
    $application->primaryApplicant()->occupancies->first->isCurrent()->update([
        'residential_situation' => (string) ResidentialSituation::livingWithParents(),
    ]);

    $body = SubmitApplicationRequest::make($application->lenderSubmission)->body()->get('Application');

    $this->assertArrayNotHasKey('monthlyRent', $body['housing']);
    $this->assertArrayNotHasKey('propertyValue', $body['housing']);
    $this->assertArrayNotHasKey('monthlyMortgage', $body['housing']);
    $this->assertArrayNotHasKey('mortgageBalance', $body['housing']);
});

it('correctly sets spouse income based on marital status', function (
    string $maritalStatus,
    string $value,
): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_SECURED_PLENTI);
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
})->with('applicantMaritalStatusProvider');

it('excludes policy purchase', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_SECURED_PLENTI);
    $application->purchases()->delete();

    $application->purchases()->save(
        Purchase::factory()->insurance()->create()
    );

    $application->purchases()->save(
        Purchase::factory()->motorVehicle()->make()
    );

    $request = new SubmitApplicationRequest($application->fresh()->lenderSubmission);

    expect($request->body()->all())
        ->Application->loan->financeType->toBe(FinanceType::purchase()->value)
        ->Application->loan->modelYear->toBe(2019)
        ->Application->loan->purchasedPrice->toBe('88296')
        ->Application->loan->saleType->toBe(SaleType::private()->value);
});

function plentiRequestFromApplication(Application $application)
{
    $request = new SubmitApplicationRequest($application->lenderSubmission);

    expect($request->body()->all())->toMatchSnapshot();
}

dataset('residentialSituationProvider', function () {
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
});

dataset('residentialSituationWithInvestmentProvider', function () {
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
});

dataset('balloonDataProvider', function () {
    yield 'Loan term 36 mos and balloon < 50' => [36, 5000, 10000, 50];

    yield 'Loan term != 36 mos' => [48, 5000, 10000, 35];

    yield 'Defaults to 35% if Balloon > 50' => [60, 10000, 20000, 35];
});

dataset('yearsProvider', function () {
    yield '< 25 years' => ['2015-03-01', 8, 6];

    yield 'exactly 25 years' => ['1998-09-25', 24, 11];

    yield '> 25 years' => ['1997-03-01', 24, 11];
});

dataset('residentialSituationNoMortgageProvider', function () {
    yield 'Renter - Agent' => ['renterAgent'];

    yield 'Renter - Private' => ['renterPrivate'];

    yield 'Employer Provided' => ['employerProvided'];

    yield 'Boarder' => ['boarder'];
});

dataset('applicantMaritalStatusProvider', function () {
    yield 'Single' => ['Single', '0'];

    yield 'Married' => ['Married', '100'];

    yield 'De Facto' => ['DeFacto', '100'];
});
