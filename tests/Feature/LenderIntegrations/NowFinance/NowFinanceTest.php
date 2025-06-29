<?php

declare(strict_types=1);

use App\Http\Helpers\LenderHelpers;
use App\Lenders\Integrations\MoneyPlace\Enum\CreditCardPayment;
use App\Lenders\Integrations\NowFinance\AccessSeeker;
use App\Lenders\Integrations\NowFinance\Enum\AdditionalLoanPurpose;
use App\Lenders\Integrations\NowFinance\NowFinance;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Liability as NodifiLiability;
use App\Models\Application\LivingExpense;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Money\Money;
use Database\Seeders\Tests\Applications\Consumer\NowFinanceSeeder;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    NowFinance::class,
)->group('Services', 'Lenders', 'Lenders-NowFinance');

it('can get income per tax correctly', function (
    string $frequency,
    float $netMonthlyIncome,
    float $expected,
) {
    $this->assertEquals($expected, $this->getIncomeAfterTax($netMonthlyIncome, $frequency));
})->with('monthlyFrequencyValueProvider');

it('uses business name as employer name if self employed', function () {
    $income = Income::factory()->currentSelfEmployed()->make(['business_name' => "Sam's Combovers"]);

    $nfIncome = $this->getEmployerIncomeDetails([$income], ['employment_status' => ['Self-Employed - Company' => 'self_employed']], '');

    $this->assertEquals("Sam's Combovers", $nfIncome['employer_name']);
});

it('uses nature of business as job description if self employed', function () {
    $income = Income::factory()->currentSelfEmployed()->make(['nature_of_business' => 'Terrible Haircuts']);

    $nfIncome = $this->getEmployerIncomeDetails([$income], ['employment_status' => ['Self-Employed - Company' => 'self_employed']], '');

    $this->assertEquals('Terrible Haircuts', $nfIncome['job_description']);
});

it('correctly defaults income frequency to monthly', function (string $frequency, string $expected) {
    $income = Income::factory()->currentPaygEmployment()->make(['income_period' => $frequency]);

    $nfIncome = $this->getEmployerIncomeDetails(
        [$income],
        ['income_frequency' => [
            'Weekly' => 'weekly',
            'Fortnightly' => 'fortnightly',
            'Monthly' => 'monthly',
            'Annual' => 'monthly',
        ]],
        ''
    );

    $this->assertSame($expected, $nfIncome['income_frequency']);
})->with('incomeFrequencyProvider');

it('correctly sets the nbs and borrower income', function () {
    $application = Application::factory()->consumerNonBorrowingSpouse()->create();
    $application->incomes()->delete();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentPaygEmployment()->make(['net_monthly_amount' => 50442.0])
    )->application()->associate($application);

    $application->getNonBorrower()->incomes()->save(
        Income::factory()->currentPaygEmployment()->make(['net_monthly_amount' => 10250.0])
    )->application()->associate($application);

    $result = $this->getApplicantEmployerDetails(
        $application->people,
        [
            'employment_status' => ['Full-Time' => 'permanent'],
            'income_frequency' => ['Monthly' => 'monthly'],
        ]
    );

    $this->assertSame(50442, $result['income_after_tax']);
    $this->assertSame(10250, $result['partner_income_after_tax']);
});

it('excludes previous income in getting the income per tax', function () {
    $application = Application::factory()->consumerIndividual()->create();
    $application->incomes()->delete();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentPaygEmployment()->make(['net_monthly_amount' => 50442.0])
    )->application()->associate($application);

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->secondaryAgePension()->make(['net_monthly_amount' => 10000.0])
    )->application()->associate($application);

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->previousPaygEmployment()->make(['net_monthly_amount' => 12000.0])
    )->application()->associate($application);

    $result = $this->getApplicantEmployerDetails(
        $application->people,
        [
            'employment_status' => ['Full-Time' => 'permanent'],
            'income_frequency' => ['Monthly' => 'monthly'],
        ]
    );

    $this->assertSame(60442, $result['income_after_tax']);
});

it('defaults duration months when its zero', function () {
    $this->travelTo('2023-06-20');

    $application = Application::factory()->consumerIndividual()->create();
    $application->incomes()->delete();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentPaygEmployment()->make(['start_date' => '2023-06-01'])
    )->application()->associate($application);

    $result = $this->getApplicantEmployerDetails(
        $application->people,
        [
            'employment_status' => ['Full-Time' => 'permanent'],
            'income_frequency' => ['Monthly' => 'monthly'],
        ]
    );

    $this->assertEquals(1, $result['duration_months']);
});

it('correctly gets duration months', function () {
    $this->travelTo('2023-06-20');

    $application = Application::factory()->consumerIndividual()->create();
    $application->incomes()->delete();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentPaygEmployment()->make(['start_date' => '2015-06-01'])
    )->application()->associate($application);

    $result = $this->getApplicantEmployerDetails(
        $application->people,
        [
            'employment_status' => ['Full-Time' => 'permanent'],
            'income_frequency' => ['Monthly' => 'monthly'],
        ]
    );

    expect($result['duration_months'])->toBe(96);
});

it('correctly sets debts to be paid out yes', function () {
    $application = Application::factory()->consumerJoint()->create();
    $application->liabilities()->delete();
    $application->liabilities()->saveMany(
        $set1liabilities = NodifiLiability::factory()->count(4)->creditCard()->state(new Sequence(
            [
                'amount_owing' => 1000,
                'to_be_paid_out' => 'Yes',
            ],
            [
                'amount_owing' => 12345,
                'to_be_paid_out' => 'No',
            ],
            [
                'amount_owing' => 123456.1,
                'to_be_paid_out' => 'Yes',
            ],
            [
                'amount_owing' => 123456.126,
                'to_be_paid_out' => 'Yes',
            ]
        ))->create()
    );

    $set1liabilities->each(fn ($liability) => $liability->people()->attach($application->primaryApplicant()));

    $nfDebts = $this->getDebts('Debt Consolidation', $application);

    $this->assertSame('Credit Card', $nfDebts['debt_payee_1']);
    $this->assertSame('1000.00', $nfDebts['debt_amount_1']);
    $this->assertSame('Credit Card', $nfDebts['debt_payee_2']);
    $this->assertSame('123456.10', $nfDebts['debt_amount_2']);
    $this->assertSame('Credit Card', $nfDebts['debt_payee_3']);
    $this->assertSame('123456.13', $nfDebts['debt_amount_3']);
});

it('returns current months only for length residence', function () {
    $this->travelTo('2023-06-20');

    $application = Application::factory()->consumerIndividual()->create();
    $application->incomes()->delete();
    $application->occupancies()->delete();

    // Occupancies
    $application->primaryApplicant()->occupancies()->save(
        Occupancy::factory()->ownerOccupied()->current()->create([
            'start_date' => Date::parse('2022-01-01'),
        ])
    )->application()->associate($application);

    $application->primaryApplicant()->occupancies()->save(
        Occupancy::factory()->ownerOccupied()->previous()->create([
            'start_date' => Date::parse('2013-01-01'),
            'end_date' => Date::parse('2020-03-01'),
        ])
    )->application()->associate($application);

    $this->assertSame(17, $this->getLengthResidence($application->primaryApplicant()->occupancies));
});

it('defaults current length residence month into one', function () {
    $this->travelTo('2024-01-05');

    $application = Application::factory()->consumerIndividual()->create();
    $application->incomes()->delete();
    $application->occupancies()->delete();

    // Occupancies
    $application->primaryApplicant()->occupancies()->save(
        Occupancy::factory()->ownerOccupied()->current()->create([
            'start_date' => Date::parse('2023-12-20'),
        ])
    )->application()->associate($application);

    $application->primaryApplicant()->occupancies()->save(
        Occupancy::factory()->ownerOccupied()->previous()->create([
            'start_date' => Date::parse('2018-02-01'),
            'end_date' => Date::parse('2023-12-19'),
        ])
    )->application()->associate($application);

    $this->assertSame(1, $this->getLengthResidence($application->primaryApplicant()->occupancies));
});

it('correctly set loan purpose description as personal loan reason when its not being set', function (
    string $personalLoanReason,
    string $expectedMapping,
    string $expectedLoanDescription,
) {
    $this->travelTo('2023-06-20');

    $application = Application::factory()->consumerIndividual()->create();

    $application->loan->update([
        'personal_loan_reason' => $personalLoanReason,
        'lender' => [
            'nowFinance' => [
                'otherLoanPurposeDescription' => null,
            ],
        ],
    ]);

    $accessSeeker = new AccessSeeker($application, LenderHelpers::getEnumValues('NowFinance'));
    $payload = $accessSeeker->setPayload();

    $this->assertSame($expectedMapping, $payload['loan_purpose']->value);
    $this->assertSame($expectedLoanDescription, $payload['loan_purpose_description']);
})->with('personalLoanReasonProvider');

it('correctly sets the state to current address state when it is outside au', function () {
    $this->travelTo('2023-06-20');

    $this->seed(NowFinanceSeeder::class);
    $application = Application::firstWhere('guid', NowFinanceSeeder::APPLICATION_UNSECURED_NOW_FINANCE);

    $application->primaryApplicant()->occupancies->first->isCurrent()->address->update([
        'state' => 'South Australia',
    ]);

    $application->primaryApplicant()->occupancies->first->isPrevious()->address->update([
        'state' => 'Outside Australia',
    ]);

    $addresses = $this->getAddresses($application->primaryApplicant()->occupancies, [
        'state' => ['Western Australia' => 'WA', 'South Australia' => 'SA'],
        'street' => ['ALLEY'],
    ], '');

    $this->assertSame('SA', $addresses['previous_state']);
});

it('correctly maps address details', function () {
    $this->travelTo('2023-06-20');

    $this->seed(NowFinanceSeeder::class);
    $application = Application::firstWhere('guid', NowFinanceSeeder::APPLICATION_UNSECURED_NOW_FINANCE);

    expect($this->getAddresses($application->primaryApplicant()->occupancies, [
        'state' => ['Western Australia' => 'WA', 'South Australia' => 'SA'],
        'street' => ['ALLEY'],
    ], ''))->toMatchSnapshot();
});

it('correctly sets address unit number', function () {
    $this->travelTo('2023-06-20');

    $this->seed(NowFinanceSeeder::class);
    $application = Application::firstWhere('guid', NowFinanceSeeder::APPLICATION_UNSECURED_NOW_FINANCE);

    $application->primaryApplicant()->occupancies->first->isCurrent()->address->update([
        'street_number' => '3/45',
    ]);

    $details = $this->getAddresses($application->primaryApplicant()->occupancies, [
        'state' => ['Western Australia' => 'WA', 'South Australia' => 'SA'],
        'street' => ['ALLEY'],
    ], '');

    $this->assertSame('3', $details['current_unit_number']);
    $this->assertSame('45', $details['current_street_number']);
});

it('sets address unit number to null when it doesnt have', function () {
    $this->travelTo('2023-06-20');

    $this->seed(NowFinanceSeeder::class);
    $application = Application::firstWhere('guid', NowFinanceSeeder::APPLICATION_UNSECURED_NOW_FINANCE);

    $application->primaryApplicant()->occupancies->first->isCurrent()->address->update([
        'street_number' => '45',
    ]);

    $details = $this->getAddresses($application->primaryApplicant()->occupancies, [
        'state' => ['Western Australia' => 'WA', 'South Australia' => 'SA'],
        'street' => ['ALLEY'],
    ], '');

    expect($details['current_unit_number'])->toBeNull();
    expect($details['current_street_number'])->toBe('45');
});

it('correctly returns value of lender specific field', function () {
    $this->travelTo('2023-06-20');

    $application = Application::factory()->consumerIndividual()->create();

    $application->loan->update([
        'lender' => [
            'nowFinance' => [
                'additionalLoanAmount' => Money::make(5000),
                'additionalLoanPurpose' => AdditionalLoanPurpose::Other,
                'additionalDescription' => 'Education',
                'otherLoanPurposeDescription' => 'Renovation',
            ],
        ],
        'personal_loan_reason' => 'Debt Consolidation',
    ]);

    // Occupancies
    $application->primaryApplicant()->liabilities()->save(
        NodifiLiability::factory()->creditCard()->create([
            'interest_rate' => 5,
            'to_be_paid_out' => 'Yes',
            'financial_institution' => 'Latitude',
            'lender' => [
                'moneyPlace' => [
                    'creditCardPayments' => CreditCardPayment::ahead(),
                ],
            ],
        ])
    )->application()->associate($application);

    $accessSeeker = new AccessSeeker($application, LenderHelpers::getEnumValues('NowFinance'));
    $payload = $accessSeeker->setPayload();

    $this->assertSame(5000.0, $payload['additional_loan_purpose']['loan_amount']);
    $this->assertSame(AdditionalLoanPurpose::Other, $payload['additional_loan_purpose']['loan_purpose']);
    $this->assertSame('Education', $payload['additional_loan_purpose']['description']);
    $this->assertSame('Renovation', $payload['loan_purpose_description']);
});

it('correctly returns additional loan purpose', function () {
    $this->travelTo('2023-06-20');

    $application = Application::factory()->consumerIndividual()->create();

    $application->loan->update([
        'lender' => [
            'nowFinance' => [
                'additionalLoanAmount' => Money::make(5000),
                'additionalLoanPurpose' => AdditionalLoanPurpose::Other,
                'additionalDescription' => 'Education',
            ],
        ],
        'personal_loan_reason' => 'Debt Consolidation',
    ]);

    $application->primaryApplicant()->liabilities()->save(
        NodifiLiability::factory()->creditCard()->create([
            'amount_owing' => 5000,
            'to_be_paid_out' => 'Yes',
            'financial_institution' => 'Latitude',
            'lender' => [
                'moneyPlace' => [
                    'creditCardPayments' => CreditCardPayment::ahead(),
                ],
            ],
        ])
    )->application()->associate($application);

    $application->primaryApplicant()->liabilities()->save(
        NodifiLiability::factory()->creditCard()->create([
            'amount_owing' => 6000,
            'to_be_paid_out' => 'Yes',
            'financial_institution' => 'Latitude',
            'lender' => [
                'moneyPlace' => [
                    'creditCardPayments' => CreditCardPayment::ahead(),
                ],
            ],
        ])
    )->application()->associate($application);

    $application->primaryApplicant()->liabilities()->save(
        NodifiLiability::factory()->creditCard()->create([
            'amount_owing' => 1000,
            'to_be_paid_out' => 'Yes',
            'financial_institution' => 'Latitude',
            'lender' => [
                'moneyPlace' => [
                    'creditCardPayments' => CreditCardPayment::ahead(),
                ],
            ],
        ])
    )->application()->associate($application);

    $accessSeeker = new AccessSeeker($application, LenderHelpers::getEnumValues('NowFinance'));
    $payload = $accessSeeker->setPayload();

    $this->assertSame(5000.0, $payload['additional_loan_purpose']['loan_amount']);
    $this->assertSame(AdditionalLoanPurpose::Other, $payload['additional_loan_purpose']['loan_purpose']);
    $this->assertSame('Education', $payload['additional_loan_purpose']['description']);
});

it('does not return additional loan purpose if conditions arent met', function () {
    $this->travelTo('2023-06-20');

    $application = Application::factory()->consumerIndividual()->create();

    // Liabilities
    $application->primaryApplicant()->liabilities()->save(
        NodifiLiability::factory()->creditCard()->create([
            'interest_rate' => 5,
            'to_be_paid_out' => 'No',
            'financial_institution' => 'Latitude',
            'lender' => [
                'moneyPlace' => [
                    'creditCardPayments' => CreditCardPayment::ahead(),
                ],
            ],
        ])
    )->application()->associate($application);

    $accessSeeker = new AccessSeeker($application, LenderHelpers::getEnumValues('NowFinance'));
    $payload = $accessSeeker->setPayload();

    $this->assertEmpty($payload['additional_loan_purpose']);
});

it('returns secondary income if previous income is null for income details', function () {
    $application = Application::factory()->consumerIndividual()->create();
    $application->incomes()->delete();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentPaygEmployment()->make()
    )->application()->associate($application);

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->secondaryPaygEmployment()->make()
    )->application()->associate($application);

    $result = $this->getEmployerIncomeDetails($application->primaryApplicant()->incomes()->get(), ['employment_status' => ['Self-Employed - Company' => 'self_employed']], '');

    $this->assertArrayHasKey('previous_employment_status', $result);
});

it('returns secondary income if previous income is null for duration monts', function () {
    $application = Application::factory()->consumerIndividual()->create();
    $application->incomes()->delete();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentPaygEmployment()->make([
            'start_date' => '2023-10-01',
        ])
    )->application()->associate($application);

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->secondaryPaygEmployment()->make([
            'start_date' => '2020-10-01',
            'end_date' => '2023-10-31',
        ])
    )->application()->associate($application);

    $result = $this->getApplicantEmployerDetails(
        $application->people,
        [
            'employment_status' => ['Full-Time' => 'permanent'],
            'income_frequency' => ['Monthly' => 'monthly'],
        ]
    );

    $this->assertSame(36, $result['previous_duration_months']);
});

it('returns secondary income if previous income is null for centrelink', function () {
    $application = Application::factory()->consumerIndividual()->create();
    $application->incomes()->delete();

    $application->incomes()->save(
        $income1 = Income::factory()->currentPaygEmployment()->make([
            'start_date' => '2023-10-01',
        ])
    );
    $income1->people()->attach($application->primaryApplicant());
    $income1->save();

    $application->incomes()->save(
        $income2 = Income::factory()->secondaryAgePension()->make([
            'start_date' => '2020-10-01',
            'end_date' => '2023-10-31',
            'employment_job_status' => (string) EmploymentJobStatus::otherIncome(),
        ])
    );
    $income2->people()->attach($application->primaryApplicant());
    $income2->save();

    $result = $this->getEmployerIncomeDetails(
        $application->primaryApplicant()->incomes()->get(),
        LenderHelpers::getEnumValues('NowFinance'),
        ''
    );

    $this->assertEmpty($application->incomes->first->isPrevious());
    $this->assertSame('other', $result['previous_employment_status']);
});

it('correctly returns total number of debts to be paid out yes', function () {
    $application = Application::factory()->consumerIndividual()->create();

    $application->primaryApplicant()->liabilities()->save(
        NodifiLiability::factory()->mortgageOwner()->make([
            'amount_owing' => 1000,
            'to_be_paid_out' => 'Yes',
        ])
    );

    $application->primaryApplicant()->liabilities()->save(
        NodifiLiability::factory()->creditCard()->make([
            'amount_owing' => 1000,
            'to_be_paid_out' => 'No',
        ])
    );

    $application->primaryApplicant()->liabilities()->save(
        NodifiLiability::factory()->carLoan()->make([
            'amount_owing' => 1500,
            'to_be_paid_out' => 'Yes',
        ])
    );

    $application->primaryApplicant()->liabilities()->save(
        NodifiLiability::factory()->mortgageInvestment()->make([
            'amount_owing' => 2800,
            'to_be_paid_out' => 'Yes',
        ])
    );

    $application->loan->update([
        'personal_loan_reason' => 'Debt Consolidation',
        'lender' => [
            'nowFinance' => [
                'additionalLoanAmount' => 5300,
            ],
        ],
    ]);

    $accessSeeker = new AccessSeeker($application, LenderHelpers::getEnumValues('NowFinance'));
    $payload = $accessSeeker->setPayload();

    expect($payload['no_of_debts'])->toEqual(3);
    expect($payload['additional_loan_purpose']['loan_amount'])->toEqual(5300.0);
});

it('correctly returns additional loan amount with decimal', function () {
    $application = Application::factory()->consumerIndividual()->create();

    $application->loan->update([
        'requested_required_loan_amount' => 10000,
        'actual_required_loan_amount' => 10000,
    ]);

    $application->primaryApplicant()->liabilities()->save(
        NodifiLiability::factory()->mortgageOwner()->make([
            'amount_owing' => 541.45,
            'to_be_paid_out' => 'Yes',
        ])
    );

    $application->primaryApplicant()->liabilities()->save(
        NodifiLiability::factory()->creditCard()->make([
            'amount_owing' => 809.90,
            'to_be_paid_out' => 'Yes',
        ])
    );

    $application->loan->update([
        'personal_loan_reason' => 'Debt Consolidation',
        'lender' => [
            'nowFinance' => [
                'additionalLoanAmount' => 8648.65,
            ],
        ],
    ]);

    $accessSeeker = new AccessSeeker($application, LenderHelpers::getEnumValues('NowFinance'));
    $payload = $accessSeeker->setPayload();

    expect($payload['no_of_debts'])->toEqual(2);
    expect($payload['additional_loan_purpose']['loan_amount'])->toEqual(8648.65);
});

it('correctly returns combined additional loan amount for both applicant if Joint application', function () {
    $this->travelTo('2023-06-20');
    $this->seed(NowFinanceSeeder::class);

    // $application = Application::firstWhere('guid', NowFinanceSeeder::APPLICATION_UNSECURED_NOW_FINANCE);
    $application = Application::factory()->consumerJoint()->create();
    $primaryApplicant = $application->people->filter(fn ($person) => $person->isPrimaryApplicant())->first();
    $secondaryApplicant = $application->people->filter(fn ($person) => $person->isNonPrimaryApplicant())->first();

    $currentOccupancy = $primaryApplicant->occupancies()->save(
        Occupancy::factory()->ownerOccupied()->current()->create([
            'start_date' => Date::parse('2018-01-01'),
        ])
    );

    $currentOccupancy->application()->associate($application);

    $currentAddress = $application->addresses()->save(
        Address::factory()->create()
    );
    $currentAddress->occupancies()->save($currentOccupancy);

    $currentOccupancy->load('address.application');

    $secondaryApplicant->occupancies()->save($currentOccupancy->replicate());

    $application->loan->update([
        'requested_required_loan_amount' => 10000,
        'actual_required_loan_amount' => 10000,
    ]);

    $primaryApplicant->liabilities()->save(
        NodifiLiability::factory()->mortgageOwner()->make([
            'amount_owing' => 541.45,
            'to_be_paid_out' => 'Yes',
        ])
    )->application()->associate($application)->save();

    $primaryApplicant->liabilities()->save(
        NodifiLiability::factory()->creditCard()->make([
            'amount_owing' => 809.90,
            'to_be_paid_out' => 'Yes',
        ])
    )->application()->associate($application)->save();

    $secondaryApplicant->liabilities()->save(
        NodifiLiability::factory()->creditCard()->make([
            'amount_owing' => 700,
            'to_be_paid_out' => 'Yes',
        ])
    )->application()->associate($application)->save();

    $application->loan->update([
        'loan_type' => (string) LoanType::unsecured(),
        'personal_loan_reason' => 'Debt Consolidation',
        'lender' => [
            'nowFinance' => [
                'additionalLoanAmount' => 7984.65,
            ],
        ],
    ]);

    $accessSeeker = new AccessSeeker($application, LenderHelpers::getEnumValues('NowFinance'));
    $payload = $accessSeeker->setPayload();

    expect($payload['no_of_debts'])->toEqual(3);
    expect($payload['additional_loan_purpose']['loan_amount'])->toEqual(7984.65);
});

it('correctly sets the street type', function (?string $streetType, string $expected) {
    $this->travelTo('2023-06-20');

    $this->seed(NowFinanceSeeder::class);
    $application = Application::firstWhere('guid', NowFinanceSeeder::APPLICATION_UNSECURED_NOW_FINANCE);

    $application->primaryApplicant()->occupancies->first->isCurrent()->address->update([
        'street_type' => $streetType,
    ]);

    $addresses = $this->getAddresses($application->primaryApplicant()->occupancies, [
        'state' => ['Western Australia' => 'WA', 'South Australia' => 'SA'],
        'street' => ['ALLEY', 'STREET', 'LOOP', 'DRIVE'],
    ], '');

    expect($addresses['current_street_type'])->toBe($expected);
})->with([
    'Valid Street Type - Drive' => ['Drive', 'DRIVE'],
    'Valid Street Type - Alley' => ['Alley', 'ALLEY'],
    'Valid Street Type - Loop' => ['Loop', 'LOOP'],
    'Invalid Street Type' => ['Vianca St', 'STREET'],
    'No Street Type' => [null, 'STREET'],
]);

it('correctly gets the shared amount for living expenses', function () {
    $application = Application::factory()->consumerNonBorrowingSpouse()->create();

    $application->expenses()->saveMany([
        $livingExpense = tap(Expense::factory()->livingExpenses()->create(), fn (Expense $expense) => $expense->livingExpenses()->saveMany([
            LivingExpense::factory()->groceriesFoodAndAlcohol()->make(),
            LivingExpense::factory()->motorVehicleMaintenance()->make(),
            LivingExpense::factory()->electricity()->make(),
            LivingExpense::factory()->recreationAndEntertainment()->make(),
            LivingExpense::factory()->phoneAndInternet()->make(),
            LivingExpense::factory()->earlyChildhoodEducation()->make(),
            LivingExpense::factory()->familyMaintenance()->make(),
            LivingExpense::factory()->homeAndContentsInsurance()->make(),
            LivingExpense::factory()->publicSchooling()->make(),
            LivingExpense::factory()->otherGeneralLiving()->make(),
        ])),

        $rentalExpense = Expense::factory()->renterAgent()->create([
            'payment_amount' => 800,
        ]),
    ]);

    $livingExpense->people()->attach($application->getNonBorrower());
    $livingExpense->people()->attach($application->primaryApplicant());
    $rentalExpense->people()->attach($application->getNonBorrower());
    $rentalExpense->people()->attach($application->primaryApplicant());

    $expense = $this->getLivingExpensesDetails($application->expenses, ['monthly_rental_repayments' => ['Renter - Agent']]);

    expect($expense)->toEqualCanonicalizing([
        'general_wellbeing' => 100,
        'residence_cost' => 100,
        'transport_insurance' => 100,
        'other_living_expenses' => 200,
        'monthly_rental_repayments' => 800,
    ]);
});

it('correctly gets living expenses without shared amount', function () {
    $application = Application::factory()->consumerIndividual()->create();

    $application->expenses()->saveMany([
        $livingExpense = tap(Expense::factory()->livingExpenses()->create(), fn (Expense $expense) => $expense->livingExpenses()->saveMany([
            LivingExpense::factory()->groceriesFoodAndAlcohol()->make(),
            LivingExpense::factory()->motorVehicleMaintenance()->make(),
            LivingExpense::factory()->electricity()->make(),
            LivingExpense::factory()->recreationAndEntertainment()->make(),
            LivingExpense::factory()->phoneAndInternet()->make(),
            LivingExpense::factory()->earlyChildhoodEducation()->make(),
            LivingExpense::factory()->familyMaintenance()->make(),
            LivingExpense::factory()->homeAndContentsInsurance()->make(),
            LivingExpense::factory()->publicSchooling()->make(),
            LivingExpense::factory()->otherGeneralLiving()->make(),
        ])),

        $rentalExpense = Expense::factory()->renterAgent()->create([
            'payment_amount' => 800,
        ]),
    ]);

    $livingExpense->people()->attach($application->primaryApplicant());
    $rentalExpense->people()->attach($application->primaryApplicant());

    $expense = $this->getLivingExpensesDetails($application->expenses, ['monthly_rental_repayments' => ['Renter - Agent']]);

    expect($expense)->toEqualCanonicalizing([
        'general_wellbeing' => 200,
        'residence_cost' => 200,
        'transport_insurance' => 200,
        'other_living_expenses' => 400,
        'monthly_rental_repayments' => 800,
    ]);
});

it('correctly returns monthly mortgage repayments', function () {
    $application = Application::factory()->consumerIndividual()->create();
    $application->liabilities()->delete();

    $application->liabilities()->save(
        $liability = NodifiLiability::factory()->mortgageInvestment()->create()
    );

    $expense1 = $application->expenses()->save(
        Expense::factory()->mortgageInvestment()->create([
            'payment_frequency' => Frequency::fortnightly()->value,
            'payment_amount' => 2000,
        ])
    );

    $liability->expenses()->save($expense1);

    $expense2 = $application->expenses()->save(
        Expense::factory()->mortgageInvestment()->create([
            'payment_frequency' => Frequency::fortnightly()->value,
            'payment_amount' => 1500,
        ])
    );

    $liability->expenses()->save($expense2);

    $enums = LenderHelpers::getEnumValues('NowFinance');
    $nfDebts = $this->getAccommodationExpensesDetails($application->liabilities, $enums);

    $this->assertSame(7583, $nfDebts['mortgage_repayment_periodic_amount']);
});

it('correctly correctly round up the amount for living expenses', function () {
    $application = Application::factory()->consumerNonBorrowingSpouse()->create();

    $application->expenses()->saveMany([
        /** @var Expense $livingExpense */
        $livingExpense = tap(Expense::factory()->livingExpenses()->create([
            'living_food_and_clothing' => 591.67,
            'living_transport' => 500,
            'living_utilities_and_rates' => 233,
            'living_lifestyle' => 552.67,
            'living_tv_and_communications' => 294,
            'living_child_care_fees' => 100,
            'living_family_maintenance' => 100,
            'living_insurance' => 80.17,
            'living_education' => 17,
            'living_other_living_expenses' => 100,
        ]), fn (Expense $expense) => $expense->livingExpenses()->saveMany([
            LivingExpense::factory()->groceriesFoodAndAlcohol()->make(['amount' => 591.67]),
            LivingExpense::factory()->motorVehicleMaintenance()->make(['amount' => 500]),
            LivingExpense::factory()->electricity()->make(['amount' => 233]),
            LivingExpense::factory()->recreationAndEntertainment()->make(['amount' => 552.67]),
            LivingExpense::factory()->phoneAndInternet()->make(['amount' => 552.67]),
            LivingExpense::factory()->earlyChildhoodEducation()->make(['amount' => 100]),
            LivingExpense::factory()->familyMaintenance()->make(['amount' => 100]),
            LivingExpense::factory()->homeAndContentsInsurance()->make(['amount' => 80.17]),
            LivingExpense::factory()->publicSchooling()->make(['amount' => 17]),
            LivingExpense::factory()->otherGeneralLiving()->make(['amount' => 100]),
        ])),
        $rentalExpense = Expense::factory()->renterAgent()->create([
            'payment_amount' => 800,
        ]),
    ]);

    $livingExpense->people()->attach($application->getNonBorrower());
    $livingExpense->people()->attach($application->primaryApplicant());
    $rentalExpense->people()->attach($application->getNonBorrower());
    $rentalExpense->people()->attach($application->primaryApplicant());

    $expense = $this->getLivingExpensesDetails($application->expenses, ['monthly_rental_repayments' => ['Renter - Agent']]);

    expect($expense)->toEqualCanonicalizing([
        'general_wellbeing' => 573,
        'residence_cost' => 393,
        'transport_insurance' => 291,
        'other_living_expenses' => 159,
        'monthly_rental_repayments' => 800,
    ]);
});

it('correctly combine debt details for 2 persons to be paid out', function () {
    $application = Application::factory()->consumerJoint()->create();
    $application->liabilities()->delete();
    $application->liabilities()->saveMany(
        $set1liabilities = NodifiLiability::factory()->count(4)->creditCard()->state(new Sequence(
            [
                'amount_owing' => 1000,
                'to_be_paid_out' => 'Yes',
            ],
            [
                'amount_owing' => 12345,
                'to_be_paid_out' => 'No',
            ],
            [
                'amount_owing' => 123456.1,
                'to_be_paid_out' => 'Yes',
            ],
            [
                'amount_owing' => 123456.126,
                'to_be_paid_out' => 'Yes',
            ]
        ))->create()
    );
    $application->liabilities()->saveMany(
        $set2liabilities = NodifiLiability::factory()->count(2)->creditCard()->state(new Sequence(
            [
                'amount_owing' => 5432,
                'to_be_paid_out' => 'Yes',
            ],
            [
                'amount_owing' => 12345,
                'to_be_paid_out' => 'No',
            ],
        ))->create()
    );

    $set1liabilities->each(fn ($liability) => $liability->people()->attach($application->primaryApplicant()));
    $set2liabilities->each(fn ($liability) => $liability->people()->attach($application->secondaryPerson()));

    expect($this->getDebts('Debt Consolidation', $application))
        ->toEqualCanonicalizing([
            'debt_payee_1' => 'Credit Card',
            'debt_amount_1' => '1000.00',
            'debt_payee_2' => 'Credit Card',
            'debt_amount_2' => '123456.10',
            'debt_payee_3' => 'Credit Card',
            'debt_amount_3' => '123456.13',
            'debt_payee_4' => 'Credit Card',
            'debt_amount_4' => '5432.00',
        ]);
});

it('returns full amount of monthly_rental_repayments', function () {
    $application = Application::factory()->consumerNonBorrowingSpouse()->create();

    $application->expenses()->saveMany([
        tap(Expense::factory()->livingExpenses()->create(), fn (Expense $expense) => $expense->livingExpenses()->saveMany([
            LivingExpense::factory()->groceriesFoodAndAlcohol()->make(),
            LivingExpense::factory()->motorVehicleMaintenance()->make(),
            LivingExpense::factory()->electricity()->make(),
            LivingExpense::factory()->recreationAndEntertainment()->make(),
            LivingExpense::factory()->phoneAndInternet()->make(),
            LivingExpense::factory()->earlyChildhoodEducation()->make(),
            LivingExpense::factory()->familyMaintenance()->make(),
            LivingExpense::factory()->homeAndContentsInsurance()->make(),
            LivingExpense::factory()->publicSchooling()->make(),
            LivingExpense::factory()->otherGeneralLiving()->make(),
        ])),

        Expense::factory()->renterAgent()->create([
            'payment_amount' => 800,
        ]),
    ]);

    $expense = $this->getLivingExpensesDetails($application->expenses, ['monthly_rental_repayments' => ['Renter - Agent']]);

    expect($expense)->toEqualCanonicalizing([
        'general_wellbeing' => 200,
        'residence_cost' => 200,
        'transport_insurance' => 200,
        'other_living_expenses' => 400,
        'monthly_rental_repayments' => 800,
    ]);
});

it('returns lender percentage from non borrower spouse expense', function () {
    $application = Application::factory()->consumerNonBorrowingSpouse()->create();
    $application->expenses()->delete();

    $application->expenses()->saveMany([
        $unsecuredLoan = Expense::factory()->unsecuredPersonalLoan()->create([
            'lender_now_finance_accommodations_payed_by_partner' => 50,
            'lender_now_finance_living_expenses_payed_by_partner' => 50,
        ]),
        $renterAgent = Expense::factory()->renterAgent()->create([
            'payment_amount' => 800,
        ]),
    ]);

    $unsecuredLoan->people()->attach($application->getNonBorrower());
    $renterAgent->people()->attach($application->primaryApplicant());

    $percentage = $this->getExpensePercentage($application->getNonBorrower());

    expect($percentage)->toEqualCanonicalizing([
        'lender_now_finance_accommodations_payed_by_partner' => 50.0,
        'lender_now_finance_living_expenses_payed_by_partner' => 50.0,
    ]);
});

it('will not fail when there is no non-borrowing spouse', function () {
    $application = Application::factory()->consumerIndividual()->create();
    $application->expenses()->delete();

    $application->expenses()->saveMany([
        $unsecuredLoan = Expense::factory()->unsecuredPersonalLoan()->create(),
        $renterAgent = Expense::factory()->renterAgent()->create([
            'payment_amount' => 800,
        ]),
    ]);

    $unsecuredLoan->people()->attach($application->primaryApplicant());
    $renterAgent->people()->attach($application->primaryApplicant());

    $percentage = $this->getExpensePercentage($application->getNonBorrower());

    expect($percentage)->toEqualCanonicalizing([
        'lender_now_finance_accommodations_payed_by_partner' => 0,
        'lender_now_finance_living_expenses_payed_by_partner' => 0,
    ]);
});

it('counts shared liability as one', function () {
    $application = Application::factory()->consumerJoint()->create();
    $application->liabilities()->delete();

    $liability1 = $application->liabilities()->save(
        Liability::factory()->creditCard()->make([
            'to_be_paid_out' => 'Yes',
        ])
    );

    $liability1->people()->attach($application->primaryApplicant());
    $liability1->people()->attach($application->secondaryPerson());
    $liability1->save();

    $debts = $this->getDebts('Debt Consolidation', $application);
    expect($debts)
        ->toEqualCanonicalizing([
            'debt_payee_1' => 'Credit Card',
            'debt_amount_1' => '10000.00',
        ]);
    expect($this->getNumberOfDebts($debts))->toBe(1);
});

dataset('monthlyFrequencyValueProvider', function () {
    return [
        'Monthly' => ['Monthly', 12345.00, 12345.00],
        'Annual' => ['Annual', 12345.00, 1029.00],
        'Weekly' => ['Weekly', 12345.00, 53495.00],
        'Fortnightly' => ['Fortnightly', 12345.00, 26748.00],
        'Daily' => ['Daily', 543.00, 16516.00],
        'Quarterly' => ['Quarterly', 123.00, 41.00],
    ];
});

dataset('incomeFrequencyProvider', function () {
    return [
        'Monthly' => ['Monthly', 'monthly'],
        'Annual' => ['Annual', 'monthly'],
        'Weekly' => ['Weekly', 'monthly'],
        'Fortnightly' => ['Fortnightly', 'monthly'],
    ];
});

dataset('personalLoanReasonProvider', function () {
    return [
        'Vehicle Repairs' => ['Vehicle Repairs', 'Other', 'Vehicle Repairs'],
        'Solar Energy' => ['Solar Energy', 'Other', 'Solar Energy'],
        'Tax Debt' => ['Tax Debt', 'Other', 'Tax Debt'],
    ];
});
