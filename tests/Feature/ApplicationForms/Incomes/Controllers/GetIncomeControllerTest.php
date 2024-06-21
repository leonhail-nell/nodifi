<?php

declare(strict_types=1);

use App\ApplicationForms\Incomes\Data\Responses\IncomeData;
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
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('returns an income', function () {
    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $person = Person::factory()
        ->hasAttached($current = Income::factory()
            ->for($application)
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
            ])
        )
        ->create();

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.incomes.income.show', [
        'application' => $application->guid,
        'income' => $current->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($current) {
            expect($response)->toHaveDataStructure(IncomeData::class);

            expect($response->json())
                ->id->toBe($current->id)
                ->kind->id->toBe(Kinds\Income::PAYGEmployment()->value)
                ->situation->toBe(IncomeSituation::current()->value)
                ->startDate->toBe('2016-08-01')
                ->endDate->toBeNull()
                ->isOnProbation->toBeFalse()
                ->employmentStatus->toBe(EmploymentJobStatus::fullTime()->value)
                ->jobTitle->toBe('Web Developer')
                ->businessName->toBe('Quantum Inc')
                ->employerName->toBe("Vianca's Corporation For Company")
                ->abn->toBe('12341234123')
                ->address->fullAddress->toBe('262 Marion Road, Netley, South Australia, Australia, 5037')
                ->natureOfBusiness->toBe('Test Business')
                ->isGstRegistered->toBeTrue()
                ->gstRegisteredDate->toBe('2020-01-02')
                ->contactPersonName->toBe('Haydn McCooldude')
                ->contactPersonLandline->toBe('0412 345 678')
                ->contactPersonMobile->toBe('0412 222 222')
                ->amount->value->toBe('1234.56')
                ->period->toBe(Frequency::fortnightly()->value)
                ->grossAnnualIncome->value->toBe('678910.00')
                ->netMonthlyOvertimePay->value->toBe('1.11')
                ->netMonthlyBonuses->value->toBe('2.11')
                ->netMonthlyComission->value->toBe('3.11')
                ->netMonthlyWorkAllowance->value->toBe('4.11')
                ->noIncomeReason->toBe(NoIncomeReason::UnpaidMaternityLeave->value)
                ->additionalComments->toBe('Foo bar')
                ->otherBenefitDescritpion->toBe('Baz foo')
                ->incomeVerificationMethod->toBe(IncomeVerificationMethod::fullDocumentation()->value)
                ->reportingPeriod->toBe(ReportingPeriod::currentFYYTD()->value)
                ->revenue->value->toBe('5.11')
                ->depreciation->value->toBe('6.11')
                ->annualProfitBeforeTax->value->toBe('7.11');
        });
});

it('returns an income with useful data when all the fields are null', function () {
    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->incomes()->save($current = Income::create());

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.incomes.income.show', [
        'application' => $application->guid,
        'income' => $current->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($current) {
            expect($response->json())
                ->id->toBe($current->id)
                ->kind->id->toBeNull()
                ->situation->toBeNull()
                ->startDate->toBeNull()
                ->endDate->toBeNull()
                ->isOnProbation->toBeNull()
                ->employmentStatus->toBeNull()
                ->jobTitle->toBe('')
                ->businessName->toBe('')
                ->employerName->toBe('')
                ->abn->toBe('')
                ->address->toBeNull()
                ->natureOfBusiness->toBe('')
                ->isGstRegistered->toBeNull()
                ->gstRegisteredDate->toBeNull()
                ->contactPersonName->toBe('')
                ->contactPersonLandline->toBe('')
                ->contactPersonMobile->toBe('')
                ->amount->toBeNull()
                ->period->toBeNull()
                ->grossAnnualIncome->toBeNull()
                ->netMonthlyOvertimePay->toBeNull()
                ->netMonthlyBonuses->toBeNull()
                ->netMonthlyComission->toBeNull()
                ->netMonthlyWorkAllowance->toBeNull()
                ->noIncomeReason->toBeNull()
                ->additionalComments->toBe('')
                ->otherBenefitDescritpion->toBe('')
                ->incomeVerificationMethod->toBeNull()
                ->reportingPeriod->toBeNull()
                ->revenue->toBeNull()
                ->depreciation->toBeNull()
                ->annualProfitBeforeTax->toBeNull();
        });
});
