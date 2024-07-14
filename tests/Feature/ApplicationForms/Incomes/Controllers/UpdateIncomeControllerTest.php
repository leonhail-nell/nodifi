<?php

declare(strict_types=1);

use App\Enums\Applications\NoIncomeReason;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

it('updates a PAYG income', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $user = $this->resolveActor('user'),
    ]);

    $person = $application->people()->save(Person::factory()->create());

    $income = Income::factory()
        ->previousPaygEmployment()
        ->for($application)
        ->hasAttached($person)
        ->create();

    Passport::actingAs($user);

    patchJson(
        uri: route('api.v2.applications.forms.incomes.applicants.incomes.update', [
            'application' => $application->guid,
            'person' => $person->id,
            'income' => $income->id,
        ]),
        data: [
            'kind' => (string) Kinds\Income::PAYGEmployment(),
            'situation' => (string) IncomeSituation::current(),
            'individualIncome' => [
                'startDate' => '2020-06-24',
                'endDate' => '2021-06-24',
                'onProbation' => false,
                'employmentStatus' => (string) EmploymentJobStatus::fullTime(),
                'jobTitle' => 'Beekeeper',
            ],
            'individualIncomeDetails' => [
                'incomeAmount' => null,
                'incomePeriod' => null,
                'noIncomeReason' => null,
                'additionalComments' => null,
                'otherBenefitDescription' => null,
            ],
            'individualIncomeBaseSalary' => [
                'netStandardPay' => 1200,
                'incomePeriod' => (string) Frequency::weekly(),
                'grossAnnualIncome' => 65000,
                'netMonthlyAmount' => 4800,
            ],
            'individualIncomeAdditionalPackage' => [
                'overtimePay' => 0,
                'bonus' => 0,
                'commission' => 0,
                'workAllowance' => 0,
            ],
            'individualIncomeEmployerDetails' => [
                'employerName' => 'Foobar Beekeeping',
                'abn' => '11223344556',
                'natureOfBusiness' => 'Beekeeping',
                'address' => [
                    'streetNumber' => '123',
                    'streetName' => 'Fake',
                    'streetType' => 'Street',
                    'suburb' => 'Adelaide',
                    'state' => (string) State::southAustralia(),
                    'postcode' => '5000',
                ],
                'contactPerson' => [
                    'name' => 'Mr Boss Man',
                    'landline' => '08 8888 8888',
                    'directMobile' => '0444 444 444',
                ],
            ],
            'individualIncomeBusinessDetails' => [
                'businessName' => null,
                'natureOfBusiness' => null,
                'abn' => null,
                'gstRegistered' => null,
                'gstDateRegistered' => null,
                'address' => [
                    'streetNumber' => null,
                    'streetName' => null,
                    'streetType' => null,
                    'suburb' => null,
                    'state' => null,
                    'postcode' => null,
                ],
            ],
            'incomeSplit' => [
                'splitRentalIncome' => null,
                'primaryPerson' => [
                    'amount' => null,
                    'percentage' => null,
                ],
                'secondaryPerson' => [
                    'amount' => null,
                    'percentage' => null,
                ],
            ],
            'propertyAddress' => [
                'streetNumber' => null,
                'streetName' => null,
                'streetType' => null,
                'suburb' => null,
                'state' => null,
                'postcode' => null,
            ],
            'individualIncomeRentalAssetDetails' => [
                'assignedTo' => [],
                'assetValue' => null,
                'ownedOutright' => null,
                'liabilityDetails' => [
                    [
                        'id' => null,
                        'kind' => null,
                        'amountOwing' => null,
                        'amountFinanced' => null,
                        'financialInstitution' => null,
                        'otherInstitution' => null,
                        'toBePaidOut' => null,
                        'paymentAmount' => null,
                        'paymentFrequency' => null,
                    ],
                ],
            ],
        ]
    )
        ->assertOk();

    expect($income->refresh())
        ->start_date->format('Y-m-d')->toBe('2020-06-24')
        ->end_date->format('Y-m-d')->toBe('2021-06-24')
        ->employment_on_probation->toBe(YesNo::No->value)
        ->employment_job_status->toBe((string) EmploymentJobStatus::fullTime())
        ->job_title->toBe('Beekeeper')
        ->net_standard_pay->toBe(1200.0)
        ->income_period->toBe((string) Frequency::weekly())
        ->gross_annual_income->toBe(65000.0)
        ->net_monthly_amount->toBe(4800.0)
        ->overtime_pay_monthly_net->toBe(0.0)
        ->bonus_monthly_net->toBe(0.0)
        ->commission_monthly_net->toBe(0.0)
        ->work_allowance_net_monthly->toBe(0.0)
        ->employer_name->toBe('Foobar Beekeeping')
        ->abn->toBe('11223344556')
        ->nature_of_business->toBe('Beekeeping')
        ->employment_contact_person->toBe('Mr Boss Man')
        ->employment_contact_phone->toBe('08 8888 8888')
        ->contact_person_direct_mobile->toBe('0444 444 444')
        ->address->street_number->toBe('123')
        ->address->street_name->toBe('Fake')
        ->address->street_type->toBe('Street')
        ->address->suburb->toBe('Adelaide')
        ->address->state->toBe(State::southAustralia()->value)
        ->address->postcode->toBe('5000');
});

it('updates a rental income', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $user = $this->resolveActor('user'),
    ]);

    $person = $application->people()->save(Person::factory()->applicant()->create());
    $nbs = $application->people()->save(Person::factory()->nonBorrowingSpouse()->create());

    $income = Income::factory()
        ->rental()
        ->for($application)
        ->hasAttached($person)
        ->create();

    Passport::actingAs($user);

    patchJson(
        uri: route('api.v2.applications.forms.incomes.applicants.incomes.update', [
            'application' => $application->guid,
            'person' => $person->id,
            'income' => $income->id,
        ]),
        data: [
            'kind' => (string) Kinds\Income::rentalIncome(),
            'situation' => (string) IncomeSituation::current(),
            'individualIncome' => [
                'startDate' => '2022-06-24',
                'endDate' => null,
                'onProbation' => null,
                'employmentStatus' => null,
                'jobTitle' => null,
            ],
            'individualIncomeDetails' => [
                'incomeAmount' => null,
                'incomePeriod' => null,
                'noIncomeReason' => null,
                'additionalComments' => null,
                'otherBenefitDescription' => null,
            ],
            'individualIncomeBaseSalary' => [
                'netStandardPay' => null,
                'incomePeriod' => null,
                'grossAnnualIncome' => null,
                'netMonthlyAmount' => null,
            ],
            'individualIncomeAdditionalPackage' => [
                'overtimePay' => null,
                'bonus' => null,
                'commission' => null,
                'workAllowance' => null,
            ],
            'individualIncomeEmployerDetails' => [
                'employerName' => null,
                'abn' => null,
                'natureOfBusiness' => null,
                'address' => [
                    'streetNumber' => null,
                    'streetName' => null,
                    'streetType' => null,
                    'suburb' => null,
                    'state' => null,
                    'postcode' => null,
                ],
                'contactPerson' => [
                    'name' => null,
                    'landline' => null,
                    'directMobile' => null,
                ],
            ],
            'individualIncomeBusinessDetails' => [
                'businessName' => null,
                'natureOfBusiness' => null,
                'abn' => null,
                'gstRegistered' => null,
                'gstDateRegistered' => null,
                'address' => [
                    'streetNumber' => null,
                    'streetName' => null,
                    'streetType' => null,
                    'suburb' => null,
                    'state' => null,
                    'postcode' => null,
                ],
            ],
            'incomeSplit' => [
                'splitRentalIncome' => true,
                'primaryPerson' => [
                    'amount' => null,
                    'percentage' => 60,
                ],
                'secondaryPerson' => [
                    'amount' => null,
                    'percentage' => null,
                ],
            ],
            'propertyAddress' => [
                'streetNumber' => '111',
                'streetName' => 'One',
                'streetType' => 'Road',
                'suburb' => 'One Suburb',
                'state' => (string) State::southAustralia(),
                'postcode' => '1111',
            ],
            'individualIncomeRentalAssetDetails' => [
                'assignedTo' => [
                    $nbs->id,
                ],
                'assetValue' => 123456.78,
                'ownedOutright' => false,
                'liabilityDetails' => [
                    [
                        'id' => null,
                        'kind' => (string) Kinds\Liability::mortgageInvestment(),
                        'amountOwing' => 67890.0,
                        'amountFinanced' => 100000.0,
                        'financialInstitution' => (string) FinancialInstitution::CBA(),
                        'otherInstitution' => 'Another Bank',
                        'toBePaidOut' => false,
                        'paymentAmount' => 1234.0,
                        'paymentFrequency' => (string) Frequency::fortnightly(),
                    ],
                ],
            ],
        ]
    )
        ->assertOk();

    expect($income->refresh())
        ->kind_id->toBe((string) Kinds\Income::rentalIncome())
        ->income_situation->toBe((string) IncomeSituation::current())
        ->primary_income_split->toBe(60)
        ->start_date->format('Y-m-d')->toBe('2022-06-24')
        ->end_date->toBeNull()
        ->address->street_number->toBe('111')
        ->address->street_name->toBe('One')
        ->address->street_type->toBe('Road')
        ->address->suburb->toBe('One Suburb')
        ->address->state->toBe(State::southAustralia()->value)
        ->address->postcode->toBe('1111');

    expect($income->people)
        ->toHaveCount(2);

    expect($income->assets)
        ->toHaveCount(1)
        ->first()->asset_value->toBe(123456.78);

    expect($income->assets->first()->liabilities)
        ->toHaveCount(1)
        ->get(0)->kind_id->toBe((string) Kinds\Liability::mortgageInvestment())
        ->get(0)->amount_owing->toBe(67890.0)
        ->get(0)->amount_financed->toBe(100000.0)
        ->get(0)->financial_institution->toBe((string) FinancialInstitution::CBA())
        ->get(0)->other_institution->toBe('Another Bank')
        ->get(0)->to_be_paid_out->toBe(YesNo::No->value)
        ->get(0)->expenses()->first()->payment_amount->toBe(1234.0)
        ->get(0)->expenses()->first()->payment_frequency->toBe((string) Frequency::fortnightly());
});

it('updates a rental income with existing financial objects', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $user = $this->resolveActor('user'),
    ]);

    $person = $application->people()->save(Person::factory()->applicant()->create());
    $nbs = $application->people()->save(Person::factory()->nonBorrowingSpouse()->create());

    $income = FinancialObject::empty()
        ->addIncome(Income::factory()
            ->hasAttached($person)
            ->rental()
            ->create()
        )
        ->addAsset(Asset::factory()->create())
        ->addLiability(
            liability: Liability::factory()->create(),
            attachedExpense: Expense::factory()->create()
        )
        ->attachParty($person)
        ->attachApplication($application)
        ->income;

    Passport::actingAs($user);

    patchJson(
        uri: route('api.v2.applications.forms.incomes.applicants.incomes.update', [
            'application' => $application->guid,
            'person' => $person->id,
            'income' => $income->id,
        ]),
        data: [
            'kind' => (string) Kinds\Income::rentalIncome(),
            'situation' => (string) IncomeSituation::current(),
            'individualIncome' => [
                'startDate' => '2022-06-24',
                'endDate' => null,
                'onProbation' => null,
                'employmentStatus' => null,
                'jobTitle' => null,
            ],
            'individualIncomeDetails' => [
                'incomeAmount' => null,
                'incomePeriod' => null,
                'noIncomeReason' => null,
                'additionalComments' => null,
                'otherBenefitDescription' => null,
            ],
            'individualIncomeBaseSalary' => [
                'netStandardPay' => null,
                'incomePeriod' => null,
                'grossAnnualIncome' => null,
                'netMonthlyAmount' => null,
            ],
            'individualIncomeAdditionalPackage' => [
                'overtimePay' => null,
                'bonus' => null,
                'commission' => null,
                'workAllowance' => null,
            ],
            'individualIncomeEmployerDetails' => [
                'employerName' => null,
                'abn' => null,
                'natureOfBusiness' => null,
                'address' => [
                    'streetNumber' => null,
                    'streetName' => null,
                    'streetType' => null,
                    'suburb' => null,
                    'state' => null,
                    'postcode' => null,
                ],
                'contactPerson' => [
                    'name' => null,
                    'landline' => null,
                    'directMobile' => null,
                ],
            ],
            'individualIncomeBusinessDetails' => [
                'businessName' => null,
                'natureOfBusiness' => null,
                'abn' => null,
                'gstRegistered' => null,
                'gstDateRegistered' => null,
                'address' => [
                    'streetNumber' => null,
                    'streetName' => null,
                    'streetType' => null,
                    'suburb' => null,
                    'state' => null,
                    'postcode' => null,
                ],
            ],
            'incomeSplit' => [
                'splitRentalIncome' => true,
                'primaryPerson' => [
                    'amount' => null,
                    'percentage' => 60,
                ],
                'secondaryPerson' => [
                    'amount' => null,
                    'percentage' => null,
                ],
            ],
            'propertyAddress' => [
                'streetNumber' => '111',
                'streetName' => 'One',
                'streetType' => 'Road',
                'suburb' => 'One Suburb',
                'state' => (string) State::southAustralia(),
                'postcode' => '1111',
            ],
            'individualIncomeRentalAssetDetails' => [
                'assignedTo' => [
                    $nbs->id,
                ],
                'assetValue' => 123456.78,
                'ownedOutright' => false,
                'liabilityDetails' => [
                    [
                        'id' => null,
                        'kind' => (string) Kinds\Liability::mortgageInvestment(),
                        'amountOwing' => 67890.0,
                        'amountFinanced' => 100000.0,
                        'financialInstitution' => (string) FinancialInstitution::CBA(),
                        'otherInstitution' => 'Another Bank',
                        'toBePaidOut' => false,
                        'paymentAmount' => 1234.0,
                        'paymentFrequency' => (string) Frequency::fortnightly(),
                    ],
                ],
            ],
        ]
    )
        ->assertOk();

    expect($income->refresh())
        ->kind_id->toBe((string) Kinds\Income::rentalIncome())
        ->income_situation->toBe((string) IncomeSituation::current())
        ->primary_income_split->toBe(60)
        ->start_date->format('Y-m-d')->toBe('2022-06-24')
        ->end_date->toBeNull()
        ->address->street_number->toBe('111')
        ->address->street_name->toBe('One')
        ->address->street_type->toBe('Road')
        ->address->suburb->toBe('One Suburb')
        ->address->state->toBe(State::southAustralia()->value)
        ->address->postcode->toBe('1111');

    expect($income->people)
        ->toHaveCount(2);

    expect($income->assets)
        ->toHaveCount(1)
        ->first()->asset_value->toBe(123456.78)
        ->first()->address->street_number->toBe('111')
        ->first()->address->street_name->toBe('One')
        ->first()->address->street_type->toBe('Road')
        ->first()->address->suburb->toBe('One Suburb')
        ->first()->address->state->toBe(State::southAustralia()->value)
        ->first()->address->postcode->toBe('1111');

    expect($income->assets->first()->liabilities)
        ->toHaveCount(1)
        ->get(0)->kind_id->toBe((string) Kinds\Liability::mortgageInvestment())
        ->get(0)->amount_owing->toBe(67890.0)
        ->get(0)->amount_financed->toBe(100000.0)
        ->get(0)->financial_institution->toBe((string) FinancialInstitution::CBA())
        ->get(0)->other_institution->toBe('Another Bank')
        ->get(0)->to_be_paid_out->toBe(YesNo::No->value)
        ->get(0)->expenses()->first()->payment_amount->toBe(1234.0)
        ->get(0)->expenses()->first()->payment_frequency->toBe((string) Frequency::fortnightly());
});

it('updates an "other" income', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $user = $this->resolveActor('user'),
    ]);

    $person = $application->people()->save(Person::factory()->create());

    $income = Income::factory([
        'kind_id' => Kinds\Income::noIncome(),
    ])
        ->for($application)
        ->hasAttached($person)
        ->create();

    Passport::actingAs($user);

    patchJson(
        uri: route('api.v2.applications.forms.incomes.applicants.incomes.update', [
            'application' => $application->guid,
            'person' => $person->id,
            'income' => $income->id,
        ]),
        data: [
            'kind' => (string) Kinds\Income::noIncome(),
            'situation' => (string) IncomeSituation::current(),
            'individualIncome' => [
                'startDate' => '2020-06-24',
                'endDate' => '2021-06-24',
                'onProbation' => null,
                'employmentStatus' => null,
                'jobTitle' => null,
            ],
            'individualIncomeDetails' => [
                'incomeAmount' => 0,
                'incomePeriod' => (string) Frequency::monthly(),
                'noIncomeReason' => NoIncomeReason::Travel->value,
                'additionalComments' => 'Work is for the common bourgeoisie.',
                'otherBenefitDescription' => 'No benefits.',
            ],
            'individualIncomeBaseSalary' => [
                'netStandardPay' => null,
                'incomePeriod' => null,
                'grossAnnualIncome' => null,
                'netMonthlyAmount' => null,
            ],
            'individualIncomeAdditionalPackage' => [
                'overtimePay' => null,
                'bonus' => null,
                'commission' => null,
                'workAllowance' => null,
            ],
            'individualIncomeEmployerDetails' => [
                'employerName' => null,
                'abn' => null,
                'natureOfBusiness' => null,
                'address' => [
                    'streetNumber' => null,
                    'streetName' => null,
                    'streetType' => null,
                    'suburb' => null,
                    'state' => null,
                    'postcode' => null,
                ],
                'contactPerson' => [
                    'name' => null,
                    'landline' => null,
                    'directMobile' => null,
                ],
            ],
            'individualIncomeBusinessDetails' => [
                'businessName' => null,
                'natureOfBusiness' => 'My Business Nature',
                'abn' => null,
                'gstRegistered' => null,
                'gstDateRegistered' => null,
                'address' => [
                    'streetNumber' => null,
                    'streetName' => null,
                    'streetType' => null,
                    'suburb' => null,
                    'state' => null,
                    'postcode' => null,
                ],
            ],
            'incomeSplit' => [
                'splitRentalIncome' => null,
                'primaryPerson' => [
                    'amount' => null,
                    'percentage' => null,
                ],
                'secondaryPerson' => [
                    'amount' => null,
                    'percentage' => null,
                ],
            ],
            'propertyAddress' => [
                'streetNumber' => null,
                'streetName' => null,
                'streetType' => null,
                'suburb' => null,
                'state' => null,
                'postcode' => null,
            ],
            'individualIncomeRentalAssetDetails' => [
                'assignedTo' => [],
                'assetValue' => null,
                'ownedOutright' => null,
                'liabilityDetails' => [
                    [
                        'id' => null,
                        'kind' => null,
                        'amountOwing' => null,
                        'amountFinanced' => null,
                        'financialInstitution' => null,
                        'otherInstitution' => null,
                        'toBePaidOut' => null,
                        'paymentAmount' => null,
                        'paymentFrequency' => null,
                    ],
                ],
            ],
        ]
    )
        ->assertOk();

    expect($income->refresh())
        ->start_date->format('Y-m-d')->toBe('2020-06-24')
        ->end_date->format('Y-m-d')->toBe('2021-06-24')
        ->net_standard_pay->toBe(0.0)
        ->income_period->toBe((string) Frequency::monthly())
        ->no_income_reason->toBe(NoIncomeReason::Travel->value)
        ->additional_notes->toBe('Work is for the common bourgeoisie.')
        ->other_benefit_description->toBe('No benefits.');
});

it('updates a self employed income', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $user = $this->resolveActor('user'),
    ]);

    $person = $application->people()->save(Person::factory()->create());

    $income = Income::factory()
        ->current()
        ->selfEmployed()
        ->for($application)
        ->hasAttached($person)
        ->create();

    Passport::actingAs($user);

    patchJson(
        uri: route('api.v2.applications.forms.incomes.applicants.incomes.update', [
            'application' => $application->guid,
            'person' => $person->id,
            'income' => $income->id,
        ]),
        data: [
            'kind' => (string) Kinds\Income::selfEmployed(),
            'situation' => (string) IncomeSituation::current(),
            'individualIncome' => [
                'startDate' => '2020-01-01',
                'endDate' => null,
                'onProbation' => null,
                'employmentStatus' => (string) EmploymentJobStatus::partTime(),
                'jobTitle' => 'Freelancer',
            ],
            'individualIncomeDetails' => [
                'incomeAmount' => null,
                'incomePeriod' => null,
                'noIncomeReason' => null,
                'additionalComments' => null,
                'otherBenefitDescription' => null,
            ],
            'individualIncomeBaseSalary' => [
                'netStandardPay' => 123.45,
                'incomePeriod' => (string) Frequency::fortnightly(),
                'grossAnnualIncome' => 30000,
                'netMonthlyAmount' => 400,
            ],
            'individualIncomeAdditionalPackage' => [
                'overtimePay' => null,
                'bonus' => null,
                'commission' => null,
                'workAllowance' => null,
            ],
            'individualIncomeEmployerDetails' => [
                'employerName' => null,
                'abn' => null,
                'natureOfBusiness' => null,
                'address' => [
                    'streetNumber' => null,
                    'streetName' => null,
                    'streetType' => null,
                    'suburb' => null,
                    'state' => null,
                    'postcode' => null,
                ],
                'contactPerson' => [
                    'name' => null,
                    'landline' => null,
                    'directMobile' => null,
                ],
            ],
            'individualIncomeBusinessDetails' => [
                'businessName' => 'My Business',
                'natureOfBusiness' => 'My Business Nature',
                'abn' => '11111111111',
                'gstRegistered' => true,
                'gstDateRegistered' => '2020-01-01',
                'address' => [
                    'streetNumber' => '222',
                    'streetName' => 'Two',
                    'streetType' => 'Street',
                    'suburb' => 'Two Suburb',
                    'state' => (string) State::victoria(),
                    'postcode' => '3000',
                ],
            ],
            'incomeSplit' => [
                'splitRentalIncome' => null,
                'primaryPerson' => [
                    'amount' => null,
                    'percentage' => null,
                ],
                'secondaryPerson' => [
                    'amount' => null,
                    'percentage' => null,
                ],
            ],
            'propertyAddress' => [
                'streetNumber' => null,
                'streetName' => null,
                'streetType' => null,
                'suburb' => null,
                'state' => null,
                'postcode' => null,
            ],
            'individualIncomeRentalAssetDetails' => [
                'assignedTo' => [],
                'assetValue' => null,
                'ownedOutright' => null,
                'liabilityDetails' => [
                    [
                        'id' => null,
                        'kind' => null,
                        'amountOwing' => null,
                        'amountFinanced' => null,
                        'financialInstitution' => null,
                        'otherInstitution' => null,
                        'toBePaidOut' => null,
                        'paymentAmount' => null,
                        'paymentFrequency' => null,
                    ],
                ],
            ],
        ]
    )
        ->assertOk();

    expect($income->refresh())
        ->start_date->format('Y-m-d')->toBe('2020-01-01')
        ->end_date->toBeNull()
        ->employment_on_probation->toBeNull()
        ->employment_job_status->toBe((string) EmploymentJobStatus::partTime())
        ->job_title->toBe('Freelancer')
        ->revenue->toBe(123.45)
        ->income_period->toBe((string) Frequency::fortnightly())
        ->gross_annual_income->toBe(30000.0)
        ->net_monthly_amount->toBe(400.0)
        ->business_name->toBe('My Business')
        ->nature_of_business->toBe('My Business Nature')
        ->abn->toBe('11111111111')
        ->self_employed_gst_registered->toBe(YesNo::Yes->value)
        ->self_employed_date_registered_gst->format('Y-m-d')->toBe('2020-01-01')
        ->address->street_number->toBe('222')
        ->address->street_name->toBe('Two')
        ->address->street_type->toBe('Street')
        ->address->suburb->toBe('Two Suburb')
        ->address->state->toBe(State::victoria()->value)
        ->address->postcode->toBe('3000');
});
