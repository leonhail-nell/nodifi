<?php

declare(strict_types=1);

use App\ApplicationForms\Incomes\Data\Responses\IncomeOverviewData;
use App\Enums\Applications\NoIncomeReason;
use App\Enums\YesNo;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\ReportingPeriod;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\FinancialObjects\IncomeSplit;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('returns applicant with incomes', function () {
    Date::setTestNow('2024-01-01');

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $person = Person::factory()
        ->consumerIndividual()
        ->hasAttached($current = Income::factory()
            ->for(Address::factory()->business())
            ->currentPaygEmployment()
            ->create([
                'abn' => '12341234123',
                'employment_on_probation' => YesNo::No->value,
                'self_employed_date_registered_gst' => '2020-01-02',
                'self_employed_gst_registered' => YesNo::Yes->value,
                'employment_contact_person' => 'Haydn McCooldude',
                'employment_contact_phone' => '0412 345 678',
                'contact_person_direct_mobile' => '0412 222 222',
                'net_standard_pay' => 1234.56,
                'investment_income' => null,
                'income_period' => Frequency::fortnightly()->value,
                'overtime_pay_monthly_net' => 1.11,
                'bonus_monthly_net' => 2.11,
                'commission_monthly_net' => 3.11,
                'work_allowance_net_monthly' => 4.11,
                'no_income_reason' => NoIncomeReason::UnpaidMaternityLeave->value,
                'additional_notes' => 'Foo bar',
                'other_benefit_description' => 'Baz foo',
                'income_verification_method' => IncomeVerificationMethod::fullDocumentation()->value,
                'reporting_period' => ReportingPeriod::currentFYYTD()->value,
                'revenue' => 5.11,
                'depreciation' => 6.11,
                'profit_before_tax_annual' => 7.11,
                'start_date' => '2022-01-01',
                'net_monthly_amount' => null,
            ])
        )
        ->hasAttached($previous = Income::factory()
            ->for(Address::factory()->business())
            ->previousPaygEmployment()
            ->create([
                'start_date' => '2021-01-01',
                'end_date' => '2021-12-31',
            ])
        )
        ->create();

    AddApplicationPart::make($application)
        ->add($person)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    actingAs($actor);

    getJson(route('api.v2.applications.forms.incomes.people.show', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($person, $current, $previous) {
            expect($response)->toHaveDataStructure(IncomeOverviewData::class);

            expect($response->json())
                ->id->toBe($person->id)
                ->name->toBe('Jane Smith')
                ->totalEmploymentHistory->toBe('3 years')
                ->hasSufficientEmploymentHistory->toBeTrue()
                ->totalMonthlyIncome->value->toBe('2685.32')
                ->currentIncomes->toHaveCount(1)
                ->currentIncomes->{0}->id->toBe($current->id)
                ->currentIncomes->{0}->kind->id->toBe(Kinds\Income::PAYGEmployment()->value)
                ->currentIncomes->{0}->situation->toBe(IncomeSituation::current()->value)
                ->currentIncomes->{0}->startDate->toBe('2022-01-01')
                ->currentIncomes->{0}->endDate->toBeNull()
                ->currentIncomes->{0}->dateRange->toBe('01/01/2022 - Current')
                ->currentIncomes->{0}->isMissingIncomePeriod->toBeFalse()
                ->currentIncomes->{0}->isOnProbation->toBeFalse()
                ->currentIncomes->{0}->employmentStatus->toBe(EmploymentJobStatus::fullTime()->value)
                ->currentIncomes->{0}->jobTitle->toBe('Web Developer')
                ->currentIncomes->{0}->businessName->toBe('Quantum Inc')
                ->currentIncomes->{0}->employerName->toBe("Vianca's Corporation For Company")
                ->currentIncomes->{0}->abn->toBe('12341234123')
                ->currentIncomes->{0}->address->fullAddress->toBe(
                    '262 Marion Road, Netley, South Australia, Australia, 5037'
                )
                ->currentIncomes->{0}->natureOfBusiness->toBe('Test Business')
                ->currentIncomes->{0}->isGstRegistered->toBeTrue()
                ->currentIncomes->{0}->gstRegisteredDate->toBe('2020-01-02')
                ->currentIncomes->{0}->contactPersonName->toBe('Haydn McCooldude')
                ->currentIncomes->{0}->contactPersonLandline->toBe('0412 345 678')
                ->currentIncomes->{0}->contactPersonMobile->toBe('0412 222 222')
                ->currentIncomes->{0}->amount->value->toBe('1234.56')
                ->currentIncomes->{0}->period->toBe(Frequency::fortnightly()->value)
                ->currentIncomes->{0}->grossAnnualIncome->value->toBe('678910.00')
                ->currentIncomes->{0}->netMonthlyOvertimePay->value->toBe('1.11')
                ->currentIncomes->{0}->netMonthlyBonuses->value->toBe('2.11')
                ->currentIncomes->{0}->netMonthlyComission->value->toBe('3.11')
                ->currentIncomes->{0}->netMonthlyWorkAllowance->value->toBe('4.11')
                ->currentIncomes->{0}->noIncomeReason->toBe(NoIncomeReason::UnpaidMaternityLeave->value)
                ->currentIncomes->{0}->additionalComments->toBe('Foo bar')
                ->currentIncomes->{0}->otherBenefitDescritpion->toBe('Baz foo')
                ->currentIncomes->{0}->incomeVerificationMethod->toBe(
                    IncomeVerificationMethod::fullDocumentation()->value
                )
                ->currentIncomes->{0}->reportingPeriod->toBe(ReportingPeriod::currentFYYTD()->value)
                ->currentIncomes->{0}->revenue->value->toBe('5.11')
                ->currentIncomes->{0}->depreciation->value->toBe('6.11')
                ->currentIncomes->{0}->annualProfitBeforeTax->value->toBe('7.11')

                ->previousIncomes->toHaveCount(1)
                ->previousIncomes->{0}->id->toBe($previous->id)
                ->previousIncomes->{0}->isMissingIncomePeriod->toBeFalse()
                ->previousIncomes->{0}->dateRange->toBe('01/01/2021 - 31/12/2021');
        });
});

it('fails when an invalid person is supplied', function () {
    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    actingAs($actor);

    $person = Person::factory()
        ->for($application)
        ->create();

    getJson(route('api.v2.applications.forms.incomes.people.show', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertUnprocessable()
        ->assertValidationFields('person');
});

it('totals income splits correctly', function () {
    $application = Application::factory()->consumerJoint()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);
    $application->incomes()->delete();

    actingAs($actor);

    $income = Income::factory()
        ->current()
        ->for($application)
        ->create([
            'kind_id' => (string) Kinds\Income::rentalIncome(),
            'investment_income' => 1000,
            'income_period' => (string) Frequency::monthly(),
        ]);

    IncomeSplit::make($income)->split(25);

    getJson(route('api.v2.applications.forms.incomes.people.show', [
        'application' => $application->guid,
        'person' => $application->primaryApplicant()->id,
    ]))
        ->assertOk()
        ->assertJsonPath('totalMonthlyIncome.value', '250.00')
        ->assertJsonPath('currentIncomes.0.monthlyAmount.value', '250.00');
});

it('returns date periods which are missing and required to meet the minimum employment history requirement within the current and previous income collections', function () {
    Date::setTestNow('2026-01-01');

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $person = Person::factory()
        ->consumerIndividual()
        ->hasAttached(Income::factory()
            ->previousPaygEmployment()
            ->create([
                'start_date' => '2023-06-01',
                'end_date' => '2023-12-01',
            ])
        )
        ->hasAttached(Income::factory()
            ->previousPaygEmployment()
            ->create([
                'start_date' => '2024-06-01',
                'end_date' => '2025-05-01',
            ])
        )
        ->create();

    AddApplicationPart::make($application)
        ->add($person)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    actingAs($actor);

    getJson(route('api.v2.applications.forms.incomes.people.show', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->currentIncomes->toHaveCount(1)
                ->currentIncomes->{0}->kind->toBeNull()
                ->currentIncomes->{0}->dateRange->toBe('02/05/2025 - Current')
                ->currentIncomes->{0}->isMissingIncomePeriod->toBeTrue()
                ->currentIncomes->{0}->situation->toBe(IncomeSituation::secondary()->value)

                ->previousIncomes->toHaveCount(4)
                ->previousIncomes->{0}->kind->id->toBe(Kinds\Income::PAYGEmployment()->value)
                ->previousIncomes->{0}->dateRange->toBe('01/06/2024 - 01/05/2025')
                ->previousIncomes->{0}->situation->toBe(IncomeSituation::previous()->value)
                ->previousIncomes->{0}->isMissingIncomePeriod->toBeFalse()

                ->previousIncomes->{1}->kind->toBeNull()
                ->previousIncomes->{1}->dateRange->toBe('02/12/2023 - 31/05/2024')
                ->previousIncomes->{1}->situation->toBe(IncomeSituation::previous()->value)
                ->previousIncomes->{1}->isMissingIncomePeriod->toBeTrue()

                ->previousIncomes->{2}->kind->id->toBe(Kinds\Income::PAYGEmployment()->value)
                ->previousIncomes->{2}->dateRange->toBe('01/06/2023 - 01/12/2023')
                ->previousIncomes->{2}->situation->toBe(IncomeSituation::previous()->value)
                ->previousIncomes->{2}->isMissingIncomePeriod->toBeFalse()

                ->previousIncomes->{3}->kind->toBeNull()
                ->previousIncomes->{3}->dateRange->toBe('01/01/2023 - 31/05/2023')
                ->previousIncomes->{3}->situation->toBe(IncomeSituation::previous()->value)
                ->previousIncomes->{3}->isMissingIncomePeriod->toBeTrue();
        });
});

it('handles also handles boundaries which span outside of the minimum required date range and relevant overlaps', function () {
    Date::setTestNow('2026-01-01');

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $person = Person::factory()
        ->consumerIndividual()
        ->hasAttached(Income::factory()
            ->previousPaygEmployment()
            ->create([
                'start_date' => '2021-06-01',
                'end_date' => '2023-12-01',
            ])
        )
        ->hasAttached(Income::factory()
            ->previousPaygEmployment()
            ->create([
                'start_date' => '2023-06-01',
                'end_date' => '2023-12-01',
            ])
        )
        ->hasAttached(Income::factory()
            ->previousPaygEmployment()
            ->create([
                'start_date' => '2024-06-01',
                'end_date' => '2025-05-01',
            ])
        )
        ->create();

    AddApplicationPart::make($application)
        ->add($person)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    actingAs($actor);

    getJson(route('api.v2.applications.forms.incomes.people.show', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->currentIncomes->toHaveCount(1)
                ->currentIncomes->{0}->kind->toBeNull()
                ->currentIncomes->{0}->dateRange->toBe('02/05/2025 - Current')
                ->currentIncomes->{0}->isMissingIncomePeriod->toBeTrue()
                ->currentIncomes->{0}->situation->toBe(IncomeSituation::secondary()->value)

                ->previousIncomes->{0}->kind->id->toBe(Kinds\Income::PAYGEmployment()->value)
                ->previousIncomes->{0}->dateRange->toBe('01/06/2024 - 01/05/2025')
                ->previousIncomes->{0}->situation->toBe(IncomeSituation::previous()->value)
                ->previousIncomes->{0}->isMissingIncomePeriod->toBeFalse()

                ->previousIncomes->{1}->kind->toBeNull()
                ->previousIncomes->{1}->dateRange->toBe('02/12/2023 - 31/05/2024')
                ->previousIncomes->{1}->situation->toBe(IncomeSituation::previous()->value)
                ->previousIncomes->{1}->isMissingIncomePeriod->toBeTrue()

                ->previousIncomes->{2}->kind->id->toBe(Kinds\Income::PAYGEmployment()->value)
                ->previousIncomes->{2}->dateRange->toBe('01/06/2023 - 01/12/2023')
                ->previousIncomes->{2}->situation->toBe(IncomeSituation::previous()->value)
                ->previousIncomes->{2}->isMissingIncomePeriod->toBeFalse()

                ->previousIncomes->{3}->kind->id->toBe(Kinds\Income::PAYGEmployment()->value)
                ->previousIncomes->{3}->dateRange->toBe('01/06/2021 - 01/12/2023')
                ->previousIncomes->{3}->situation->toBe(IncomeSituation::previous()->value)
                ->previousIncomes->{3}->isMissingIncomePeriod->toBeFalse();
        });
});

it('returns the earliest missing income period if a current income period is required', function () {
    Date::setTestNow('2026-01-01');

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $person = Person::factory()
        ->consumerIndividual()
        ->hasAttached(Income::factory()
            ->previousPaygEmployment()
            ->create([
                'start_date' => '2020-06-01',
                'end_date' => '2020-12-01',
            ])
        )
        ->hasAttached(Income::factory()
            ->previousPaygEmployment()
            ->create([
                'start_date' => '2021-06-01',
                'end_date' => '2021-12-01',
            ])
        )
        ->create();

    AddApplicationPart::make($application)
        ->add($person)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    actingAs($actor);

    getJson(route('api.v2.applications.forms.incomes.people.show', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->currentIncomes->toHaveCount(1)
                ->currentIncomes->{0}->id->toBe('')
                ->currentIncomes->{0}->kind->toBeNull()
                ->currentIncomes->{0}->dateRange->toBe('01/01/2023 - Current')
                ->currentIncomes->{0}->isMissingIncomePeriod->toBeTrue()
                ->currentIncomes->{0}->situation->toBe(IncomeSituation::secondary()->value)

                ->previousIncomes->toHaveCount(2)
                ->previousIncomes->{0}->kind->id->toBe(Kinds\Income::PAYGEmployment()->value)
                ->previousIncomes->{0}->dateRange->toBe('01/06/2021 - 01/12/2021')
                ->previousIncomes->{0}->situation->toBe(IncomeSituation::previous()->value)
                ->previousIncomes->{0}->isMissingIncomePeriod->toBeFalse()

                ->previousIncomes->{1}->kind->id->toBe(Kinds\Income::PAYGEmployment()->value)
                ->previousIncomes->{1}->dateRange->toBe('01/06/2020 - 01/12/2020')
                ->previousIncomes->{1}->situation->toBe(IncomeSituation::previous()->value)
                ->previousIncomes->{1}->isMissingIncomePeriod->toBeFalse();
        });
});

it('returns the current missing income and no previous incomes if any income exists', function () {
    Date::setTestNow('2026-01-01');

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $person = Person::factory()
        ->consumerIndividual()
        ->create();

    AddApplicationPart::make($application)
        ->add($person)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    actingAs($actor);

    getJson(route('api.v2.applications.forms.incomes.people.show', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->currentIncomes->toHaveCount(1)
                ->currentIncomes->{0}->id->toBe('')
                ->currentIncomes->{0}->kind->toBeNull()
                ->currentIncomes->{0}->dateRange->toBe('01/01/2023 - Current')
                ->currentIncomes->{0}->isMissingIncomePeriod->toBeTrue()
                ->currentIncomes->{0}->situation->toBe(IncomeSituation::secondary()->value)

                ->previousIncomes->toHaveCount(0);
        });
});

it('handles dates which have null start or ends', function () {
    Date::setTestNow('2026-01-01');

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $person = Person::factory()
        ->consumerIndividual()
        ->hasAttached(Income::factory()
            ->currentPaygEmployment()
            ->create([
                'start_date' => null,
            ])
        )
        ->hasAttached(Income::factory()
            ->previousPaygEmployment()
            ->create([
                'start_date' => '2021-06-01',
                'end_date' => '2023-12-01',
            ])
        )
        ->hasAttached(Income::factory()
            ->previousPaygEmployment()
            ->create([
                'start_date' => null,
                'end_date' => '2020-12-01',
            ])
        )
        ->hasAttached(Income::factory()
            ->previousPaygEmployment()
            ->create([
                'start_date' => '2021-06-01',
                'end_date' => null,
            ])
        )
        ->create();

    AddApplicationPart::make($application)
        ->add($person)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    actingAs($actor);

    getJson(route('api.v2.applications.forms.incomes.people.show', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->currentIncomes->toHaveCount(1)
                ->currentIncomes->{0}->kind->id->toBe(Kinds\Income::PAYGEmployment()->value)
                ->currentIncomes->{0}->dateRange->toBeNull()
                ->currentIncomes->{0}->isMissingIncomePeriod->toBeFalse()
                ->currentIncomes->{0}->situation->toBe(IncomeSituation::current()->value)

                ->previousIncomes->toHaveCount(3)

                ->previousIncomes->{0}->kind->id->toBe(Kinds\Income::PAYGEmployment()->value)
                ->previousIncomes->{0}->dateRange->toBe('01/06/2021 - 01/12/2023')
                ->previousIncomes->{0}->situation->toBe(IncomeSituation::previous()->value)
                ->previousIncomes->{0}->isMissingIncomePeriod->toBeFalse()

                ->previousIncomes->{1}->kind->id->toBe(Kinds\Income::PAYGEmployment()->value)
                ->previousIncomes->{1}->situation->toBe(IncomeSituation::previous()->value)
                ->previousIncomes->{1}->isMissingIncomePeriod->toBeFalse()

                ->previousIncomes->{2}->kind->id->toBe(Kinds\Income::PAYGEmployment()->value)
                ->previousIncomes->{2}->dateRange->toBeNull()
                ->previousIncomes->{2}->situation->toBe(IncomeSituation::previous()->value)
                ->previousIncomes->{2}->isMissingIncomePeriod->toBeFalse();
        });
});

it('handles only having an current income outside of the window', function () {
    Date::setTestNow('2026-01-01');

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $person = Person::factory()
        ->consumerIndividual()
        ->hasAttached(Income::factory()
            ->currentPaygEmployment()
            ->create([
                'start_date' => '2025-06-01',
            ])
        )
        ->create();

    AddApplicationPart::make($application)
        ->add($person)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    actingAs($actor);

    getJson(route('api.v2.applications.forms.incomes.people.show', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->currentIncomes->toHaveCount(1)
                ->currentIncomes->{0}->kind->id->toBe(Kinds\Income::PAYGEmployment()->value)
                ->currentIncomes->{0}->dateRange->toBe('01/06/2025 - Current')
                ->currentIncomes->{0}->isMissingIncomePeriod->toBeFalse()
                ->currentIncomes->{0}->situation->toBe(IncomeSituation::current()->value)

                ->previousIncomes->toHaveCount(1)

                ->previousIncomes->{0}->kind->toBeNull()
                ->previousIncomes->{0}->dateRange->toBe('01/01/2023 - 31/05/2025')
                ->previousIncomes->{0}->situation->toBe(IncomeSituation::previous()->value)
                ->previousIncomes->{0}->isMissingIncomePeriod->toBeTrue();
        });
});
