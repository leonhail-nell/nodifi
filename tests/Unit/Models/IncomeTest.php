<?php

declare(strict_types=1);

use App\Enums\Applications\NoIncomeReason;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use App\Nodifi\Enum\Values\IncomeSituation;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('identifies current income', function () {
    $this->assertTrue(
        Income::factory()->currentPaygEmployment()->create()->isCurrent()
    );
});

it('identifies secondary income', function () {
    $this->assertTrue(
        Income::factory()->secondaryPaygEmployment()->create()->isSecondary()
    );
});

it('identifies previous income', function () {
    $this->assertTrue(
        Income::factory()->previousPaygEmployment()->create()->isPrevious()
    );
});

it('handles null income situation', function () {
    $this->assertFalse(Income::factory()->create(['income_situation' => null])->isCurrent());
    $this->assertFalse(Income::factory()->create(['income_situation' => null])->isSecondary());
    $this->assertFalse(Income::factory()->create(['income_situation' => null])->isPrevious());
});

it('identifies centrelink', function (callable $kind, bool $assertion) {
    $this->assertSame($assertion, Income::make(['kind_id' => $kind()])->isCentreLink());
})->with('centrelinkProvider');

it('identifies income entity when kind not set', function () {
    $income = Income::factory()->make([
        'kind_id' => null,
        'employer_name' => 'Kramerica Industries',
    ]);

    $this->assertSame('Kramerica Industries', $income->entityName());
});

it('identifies self employed entity name', function () {
    $income = Income::factory()->selfEmployed()->make([
        'employer_name' => 'Kramerica Industries',
        'business_name' => 'Vandelay Industries',
    ]);

    $this->assertSame('Vandelay Industries', $income->entityName());
});

it('identifies payg entity name', function () {
    $income = Income::factory()->currentPaygEmployment()->make([
        'employer_name' => 'Kramerica Industries',
    ]);

    $this->assertSame('Kramerica Industries', $income->entityName());
});

it('identifies payg entity when employer is null', function () {
    $income = Income::factory()->currentPaygEmployment()->make([
        'employer_name' => null,
    ]);

    $this->assertSame(IncomeKind::PAYGEmployment()->label, $income->entityName());
});

it('identifies if employed', function (callable $kind, bool $assertion) {
    $this->assertSame($assertion, Income::make(['kind_id' => $kind()])->isEmployed());
})->with('paygEmploymentProvider');

it('sets contact phone correctly', function (callable $incomeKind, string $expected) {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->consumerIndividual()->create();

    $application->incomes->first->isCurrent()->forceFill([
        'kind_id' => (string) $incomeKind(),
        'employment_contact_phone' => '1300989493',
    ])->save();

    $application->primaryApplicant()->update([
        'mobile_phone' => '0413688492',
    ]);

    $this->assertSame($expected, $application->incomes->first->isCurrent()->contact_phone);
})->with('contactPhoneProvider');

it('identifies centrelink entity name', function () {
    $income = Income::factory()->centrelink()->make();

    $this->assertSame(IncomeKind::centrelink()->label, $income->entityName());
});

it('identifies entity name if income is not centrelink', function () {
    $income = Income::factory()->secondarySuperannuation()->make();

    $this->assertSame($income->employer_name, $income->entityName());
});

it('uses the person name if self employed and no business name', function () {
    $income = Income::factory()->selfEmployed()->make(['business_name' => null, 'employer_name' => null]);

    $this->assertEquals($income->people->first->name, $income->entityName());
});

it('identifies employer contact phone', function (
    ?string $employment_contact_phone,
    ?string $contact_person_direct_mobile,
    ?string $expected,
) {
    $this->assertSame($expected, Income::factory()->make([
        'employment_contact_phone' => $employment_contact_phone,
        'contact_person_direct_mobile' => $contact_person_direct_mobile,
    ])->employer_contact_phone);
})->with('employerContactPhoneProvider');

it('computes correctly the employment active ages', function (
    string $start,
    string $end,
    int $expectedMonths,
) {
    Date::setTestNow('2023-06-08');

    $income = Income::factory()->make([
        'start_date' => $start,
        'end_date' => $end,
    ]);

    $this->assertSame($expectedMonths, $income->months_active);
})->with('monthsProvider');

it('identifies if no income', function (callable $kind, bool $assertion) {
    $this->assertSame($assertion, Income::make(['kind_id' => $kind()])->isNoIncome());
})->with('noIncomeProvider');

it('identifies owner if person is applicant', function (string $applicantType, bool $assertion) {
    $income = Income::factory()->centrelink()
        ->has(Person::factory()->{$applicantType}())
        ->create();

    $this->assertSame($assertion, $income->isApplicantOwner());
})->with('applicantTypeProvider');

it('correctly sets abn', function (string $abn) {
    $this->assertSame('89105230019', Income::factory()->create(['abn' => $abn])->abn);
})->with('abnProvider');

it('formats existing abn records', function (string $abn) {
    $this->assertSame('89105230019', Income::make()->setRawAttributes([
        'abn' => $abn,
    ])->abn);
})->with('abnProvider');

it('identifies non employed secondary incomes', function (callable $incomeKind, bool $expected) {
    $this->assertSame($expected, Income::make([
        'kind_id' => $incomeKind(),
        'income_situation' => 'Secondary',
    ])->isSecondaryNonEmployed());
})->with('secondaryIncomeProvider');

it('rounds up duration in months', function () {
    $this->travelTo('2024-01-05');

    $income = Income::factory()->currentPaygEmployment()->make([
        'start_date' => '2023-01-07',
        'end_date' => null,
    ]);

    $this->assertEquals(12, $income->duration_in_months);
});

it('returns correct value if centrelink', function (
    callable $incomeKind,
    float $expected,
) {
    $this->assertSame($expected, Income::make([
        'kind_id' => $incomeKind(),
        'net_monthly_amount' => 100,
        'benefit_amount' => 200,
    ])->income_amount);
})->with('incomeAmountProvider');

it('returns zero if benefit and net are 0', function () {
    $this->assertSame(0.0, Income::make([
        'kind_id' => IncomeKind::PAYGEmployment(),
        'net_monthly_amount' => 0,
        'benefit_amount' => 0,
    ])->income_amount);
});

it('returns zero if benefit and net are null', function () {
    $this->assertSame(0.0, Income::make([
        'kind_id' => IncomeKind::PAYGEmployment(),
        'net_monthly_amount' => null,
        'benefit_amount' => null,
    ])->income_amount);
});

it('sets contact phone correctly for secondary applicant', function (callable $incomeKind, string $expected) {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->consumerJoint()->create();

    ($secondaryPerson = $application->people->first->isNonPrimaryApplicant())
        ->incomes->first->isCurrent()->forceFill([
            'kind_id' => (string) $incomeKind(),
            'employment_contact_phone' => '1300989493',
        ])->save();

    $secondaryPerson->update([
        'mobile_phone' => '0413688492',
    ]);

    $this->assertSame($expected, $secondaryPerson->incomes->first->isCurrent()->contact_phone);
})->with('contactPhoneProvider');

it('identifies entity name if no income', function () {
    $income = Income::factory()->make([
        'kind_id' => (string) IncomeKind::noIncome(),
    ]);

    expect($income->no_income_reason)->toBe($income->entityName());
});

it('returns the income duration', function (Income $income, string $days) {
    Date::setTestNow('2021-01-01');

    expect($income->duration->forHumans())->toBe($days);
})->with([
    'Start and end date' => fn () => [
        Income::factory()->create([
            'income_situation' => (string) IncomeSituation::current(),
            'start_date' => '2020-01-01',
            'end_date' => '2020-02-10',
        ]),
        '1 month 1 week 2 days',
    ],
    'Current with start date' => fn () => [
        Income::factory()->create([
            'income_situation' => (string) IncomeSituation::current(),
            'start_date' => '2020-01-01',
            'end_date' => null,
        ]),
        '1 year',
    ],
    'Missing data' => fn () => [
        Income::factory()->create([
            'income_situation' => (string) IncomeSituation::current(),
            'start_date' => null,
            'end_date' => null,
        ]),
        '0 seconds',
    ],
]);

it('identifies the display name for good data', function () {
    $income = Income::factory()->create([
        'kind_id' => IncomeKind::PAYGEmployment()->value,
        'job_title' => 'Bug Wrangler',
        'employer_name' => 'Foo Company',
    ]);

    expect($income->display_name)->toBe('Bug Wrangler - Foo Company');
});

it('identifies the display name with no name', function () {
    $income = Income::factory()->create([
        'kind_id' => IncomeKind::PAYGEmployment()->value,
        'job_title' => null,
        'employer_name' => null,
    ]);

    expect($income->display_name)->toBe('PAYG Employment');
});

it('identifies the display name with no kind', function () {
    $income = Income::factory()->create([
        'kind_id' => null,
        'job_title' => null,
        'employer_name' => null,
    ]);

    expect($income->display_name)->toBe('Income '.$income->id);
});

it('identifies the display name for self employed', function () {
    $income = Income::factory()->create([
        'kind_id' => IncomeKind::selfEmployed(),
        'business_name' => 'My Company',
        'nature_of_business' => 'Testing Services',
    ]);

    expect($income->display_name)->toBe('Testing Services - My Company');
});

it('identifies the display name for no income', function () {
    $income = Income::factory()->create([
        'kind_id' => IncomeKind::noIncome()->value,
        'no_income_reason' => NoIncomeReason::Prison->value,
    ]);

    expect($income->display_name)->toBe('Prison');
});

it('identifies the display name when no description is provided', function () {
    $income = Income::factory()->create([
        'kind_id' => IncomeKind::noIncome()->value,
        'no_income_reason' => null,
    ]);

    expect($income->display_name)->toBe('No Income');
});

dataset('centrelinkProvider', function () {
    return [
        'Age Pension' => [fn () => IncomeKind::agePension(), true],
        'Carer Allowance' => [fn () => IncomeKind::carerAllowance(), true],
        'Child Care Benefit' => [fn () => IncomeKind::childCareBenefit(), true],
        'Defence Service Pension' => [fn () => IncomeKind::defenceServicePension(), true],
        'Disability Support Pension' => [fn () => IncomeKind::disabilitySupportPension(), true],
        'Family Allowance' => [fn () => IncomeKind::familyAllowance(), true],
        'Family Tax Benefit' => [fn () => IncomeKind::familyTaxBenefit(), true],
        'Newstart' => [fn () => IncomeKind::newstart(), true],
        'Other Benefits' => [fn () => IncomeKind::otherBenefits(), true],
        'Parenting Payments' => [fn () => IncomeKind::parentingPayments(), true],
        'Widows Allowance' => [fn () => IncomeKind::widowsAllowance(), true],
        'Youth Allowance' => [fn () => IncomeKind::youthAllowance(), true],
        'Child Support' => [fn () => IncomeKind::childSupport(), false],
        'Null' => [fn () => null, false],
    ];
});

dataset('paygEmploymentProvider', function () {
    return [
        'PAYG Employment' => [fn () => IncomeKind::PAYGEmployment(), true],
        'Self Employed' => [fn () => IncomeKind::selfEmployed(), true],
        'Other Income' => [fn () => IncomeKind::otherIncome(), false],
        'Null' => [fn () => null, false],
    ];
});

dataset('employerContactPhoneProvider', function () {
    return [
        'Employment Contact Phone is Not Empty' => ['0484371494', '1800', '0484371494'],
        'Employment Contact Phone is Empty' => [null, '1800', '1800'],
        'Both NULL values' => [null, null, null],
    ];
});

dataset('monthsProvider', function () {
    yield 'Happy path' => [
        '2016-08-01',
        '2023-05-08',
        81,
    ];

    yield 'Zero years' => [
        '2020-01-01',
        '2020-07-01',
        6,
    ];

    yield 'Negative time' => [
        '2021-01-01',
        '2019-10-01',
        15,
    ];
});

dataset('contactPhoneProvider', function () {
    yield 'PAYG Employment' => [fn () => IncomeKind::PAYGEmployment(), '1300989493'];

    yield 'Self Employed' => [fn () => IncomeKind::selfEmployed(), '0413688492'];
});

dataset('noIncomeProvider', function () {
    return [
        'No Income' => [fn () => IncomeKind::noIncome(), true],
        'Age Pension' => [fn () => IncomeKind::agePension(), false],
        'Other Income' => [fn () => IncomeKind::otherIncome(), false],
        'Null' => [fn () => null, false],
    ];
});

dataset('applicantTypeProvider', function () {
    return [
        'Primary Applicant' => ['applicant', true],
        'NBS' => ['nonBorrowingSpouse', false],
        'Secondary Applicant' => ['nonPrimaryApplicant', true],
    ];
});

dataset('abnProvider', function () {
    yield 'No spaces' => ['89105230019'];

    yield 'With spaces in between' => ['89 105 230 019'];

    yield 'With front spaces' => [' 89 105230019'];

    yield 'With back spaces' => ['89 105230 019 '];

    yield 'With non-numeric values' => [' ab89 cde 105 fg230 019hi j'];
});

dataset('incomeAmountProvider', function () {
    yield 'PAYG Employment' => [fn () => IncomeKind::PAYGEmployment(), 100];

    yield 'Age Pension' => [fn () => IncomeKind::agePension(), 200];
});

dataset('secondaryIncomeProvider', function () {
    yield 'PAYG Employment' => [fn () => IncomeKind::PAYGEmployment(), false];

    yield 'Self Employed' => [fn () => IncomeKind::selfEmployed(), false];

    yield 'Other Income' => [fn () => IncomeKind::otherIncome(), true];

    yield 'Rental Income' => [fn () => IncomeKind::rentalIncome(), true];

    yield 'Age Pension' => [fn () => IncomeKind::agePension(), true];
});
