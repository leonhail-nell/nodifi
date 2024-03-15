<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Employment;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\Lookups\Wisr\EmploymentStatus;
use App\Nodifi\Enum\Values\Lookups\Wisr\Industry;
use App\Nodifi\Enum\Values\Lookups\Wisr\Occupation;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('correctly maps employment object', function () {
    Carbon::setTestNow('2023-02-28');

    expect(
        Employment::fromModel(
            $this->traveler->getApplication()->getPrimaryPerson()->incomes->first(),
        )->toArray()
    )->toMatchSnapshot();
});

it('handles null industry in previous employment', function () {
    $income = $this->traveler->getApplication()->getPrimaryPerson()->incomes->first->isPrevious();
    $income->update([
        'lender_wisr_industry' => null,
    ]);

    expect(Employment::fromModel($income)->toArray()['industry'])->toBe('');
});

it('correctly sets employment status when unemployed', function () {
    $this->traveler->getApplication()->getPrimaryPerson()->incomes()->delete();
    $this->traveler->getApplication()->getPrimaryPerson()->incomes()->save(
        Income::factory()->centrelink()->make([
            'income_situation' => (string) IncomeSituation::current(),
            'end_date' => null,
            'lender_wisr_occupation' => Occupation::professional(),
            'lender_wisr_industry' => Industry::technology(),
            'employment_job_status' => null,
            'gross_annual_income' => null,
        ])
    )->application()->associate($this->traveler->getApplication());

    $employment = Employment::fromModel(
        $this->traveler->getApplication()->getPrimaryPerson()->incomes->first()
    )->toArray();

    expect($employment['employmentStatus'])->toBe('unemployed');
});

it('includes centrelink income as the current income', function () {
    Date::setTestNow('2023-08-01');

    $this->traveler->getApplication()->getPrimaryPerson()->incomes()->delete();
    $this->traveler->getApplication()->getPrimaryPerson()->incomes()->save(
        Income::factory()->centrelink()->make([
            'income_situation' => (string) IncomeSituation::current(),
            'net_monthly_amount' => 50442.0,
            'benefit_amount' => 1234.0,
            'income_period' => 'Monthly',
            'start_date' => '2016-08-01',
            'end_date' => null,
            'lender_wisr_occupation' => Occupation::professional(),
            'lender_wisr_industry' => Industry::technology(),
            'employer_name' => 'Temporary Employer Name',
            'business_name' => null,
            'employment_contact_phone' => null,
            'contact_person_direct_mobile' => null,
            'employment_job_status' => null,
            'gross_annual_income' => null,
        ])
    )->application()->associate($this->traveler->getApplication());

    $employment = Employment::fromModel(
        $this->traveler->getApplication()->getPrimaryPerson()->incomes->first()
    )->toArray();

    expect($employment['employerName'])->toBe(IncomeKind::centrelink()->label);
    expect($employment['employmentStatus'])->toBe('unemployed');
    expect($employment['incomeAmount'])->toBe('50442');
    expect($employment['incomeFrequency'])->toBe('monthly');
    expect($employment['isCurrent'])->toBeTrue();
    expect($employment['isPrimaryIncome'])->toBeTrue();
    expect($employment['startDate'])->toBe('08/2016');
    expect($employment['totalMonths'])->toBe(84);
});

it('correctly sets income frequency to annual when employed', function () {
    $this->traveler->getApplication()->getPrimaryPerson()->incomes()->delete();
    $this->traveler->getApplication()->getPrimaryPerson()->incomes()->save(
        Income::factory()->currentPaygEmployment()->make([
            'end_date' => null,
            'employment_job_status' => 'Full-Time',
            'lender_wisr_occupation' => Occupation::professional(),
            'lender_wisr_industry' => Industry::technology(),
        ])
    )->application()->associate($this->traveler->getApplication());

    $employment = Employment::fromModel(
        $this->traveler->getApplication()->getPrimaryPerson()->incomes->first()
    )->toArray();

    expect($employment['employmentStatus'])->toBe('full-time');
    expect($employment['incomeFrequency'])->toBe('annual');
});

it('correctly sets income frequency to monthly when unemployed', function () {
    $this->traveler->getApplication()->getPrimaryPerson()->incomes()->delete();
    $this->traveler->getApplication()->getPrimaryPerson()->incomes()->save(
        Income::factory()->centrelink()->make([
            'income_situation' => (string) IncomeSituation::current(),
            'net_monthly_amount' => 50442.0,
            'benefit_amount' => 1234.0,
            'income_period' => 'Monthly',
            'start_date' => '2016-08-01',
            'end_date' => null,
            'lender_wisr_occupation' => Occupation::professional(),
            'lender_wisr_industry' => Industry::technology(),
            'employer_name' => 'Temporary Employer Name',
            'business_name' => null,
            'employment_contact_phone' => null,
            'contact_person_direct_mobile' => null,
            'employment_job_status' => null,
            'gross_annual_income' => null,
        ])
    )->application()->associate($this->traveler->getApplication());

    $employment = Employment::fromModel(
        $this->traveler->getApplication()->getPrimaryPerson()->incomes->first()
    )->toArray();

    expect($employment['employmentStatus'])->toBe('unemployed');
    expect($employment['incomeFrequency'])->toBe('monthly');
});

it('sets not gainfully employed as unemployed', function () {
    $this->traveler->getApplication()->getPrimaryPerson()->incomes()->delete();
    $this->traveler->getApplication()->getPrimaryPerson()->incomes()->save(
        Income::factory()->make([
            'kind_id' => (string) IncomeKind::otherIncome(),
            'income_situation' => (string) IncomeSituation::current(),
            'start_date' => '2016-08-01',
            'end_date' => null,
            'lender_wisr_occupation' => Occupation::professional(),
            'lender_wisr_industry' => Industry::technology(),
            'employer_name' => 'Other Income',
            'employment_job_status' => 'Not Gainfully Employed',
        ])
    )->application()->associate($this->traveler->getApplication());

    $employment = Employment::fromModel(
        $this->traveler->getApplication()->getPrimaryPerson()->incomes->first()
    )->toArray();

    expect($employment['employmentStatus'])->toBe('unemployed');
});

it('sets applicant phone when self employed', function () {
    $this->traveler->getApplication()->getPrimaryPerson()->incomes()->delete();

    $this->traveler->getApplication()->getPrimaryPerson()->update([
        'mobile_phone' => '0212345678',
    ]);

    $this->traveler->getApplication()->getPrimaryPerson()->incomes()->save(
        Income::factory()->make([
            'kind_id' => (string) IncomeKind::selfEmployed(),
            'income_situation' => (string) IncomeSituation::current(),
            'start_date' => '2016-08-01',
            'end_date' => null,
            'lender_wisr_occupation' => Occupation::professional(),
            'lender_wisr_industry' => Industry::technology(),
        ])
    )->application()->associate($this->traveler->getApplication());

    $employment = Employment::fromModel(
        $this->traveler->getApplication()->getPrimaryPerson()->incomes->first()
    )->toArray();

    expect($employment['employerPhone'])->toBe('0212345678');
});

it('sets other income as unemployed', function () {
    $this->traveler->getApplication()->getPrimaryPerson()->incomes()->delete();
    $this->traveler->getApplication()->getPrimaryPerson()->incomes()->save(
        Income::factory()->make([
            'kind_id' => (string) IncomeKind::superannuation(),
            'income_situation' => (string) IncomeSituation::current(),
            'start_date' => '2016-08-01',
            'end_date' => null,
            'employment_job_status' => 'Other Income',
            'gross_annual_income' => null,
            'lender_wisr_occupation' => Occupation::other(),
            'lender_wisr_industry' => Industry::other(),
        ])
    )->application()->associate($this->traveler->getApplication());

    $employment = Employment::fromModel(
        $this->traveler->getApplication()->getPrimaryPerson()->incomes->first()
    );

    EnumAssertions::assertSameEnum(EmploymentStatus::unemployed(), $employment->employmentStatus);
});

it('should only includes employed type for secondary income', function () {
    $this->traveler->getApplication()->primaryApplicant()->incomes()->delete();
    $this->traveler->getApplication()->primaryApplicant()->incomes()->save(
        Income::factory()->make([
            'kind_id' => (string) IncomeKind::PAYGEmployment(),
            'income_situation' => (string) IncomeSituation::current(),
            'start_date' => '2016-08-01',
            'end_date' => null,
            'employment_job_status' => 'Full-Time',
            'lender_wisr_occupation' => Occupation::professional(),
            'lender_wisr_industry' => Industry::technology(),
        ])
    )->application()->associate($this->traveler->getApplication());

    $this->traveler->getApplication()->primaryApplicant()->incomes()->save(
        Income::factory()->make([
            'kind_id' => (string) IncomeKind::selfEmployed(),
            'income_situation' => (string) IncomeSituation::secondary(),
            'start_date' => '2018-08-02',
            'end_date' => null,
            'lender_wisr_occupation' => Occupation::sales(),
            'lender_wisr_industry' => Industry::financeInsurance(),
            'employment_job_status' => 'Part-Time',
        ])
    )->application()->associate($this->traveler->getApplication());

    $this->traveler->getApplication()->primaryApplicant()->incomes()->save(
        Income::factory()->make([
            'kind_id' => (string) IncomeKind::rentalIncome(),
            'income_situation' => (string) IncomeSituation::secondary(),
            'start_date' => '2018-01-02',
            'end_date' => null,
            'employment_job_status' => 'Other Income',
            'gross_annual_income' => null,
        ])
    )->application()->associate($this->traveler->getApplication());

    $employments = Employment::fromPerson(
        $this->traveler->getApplication()->primaryApplicant()
    );

    expect(count($employments))->toEqual(2);
});

it('should includes secondary income when employment is less than three years', function () {
    Date::setTestNow('2023-10-27');

    $this->traveler->getApplication()->primaryApplicant()->incomes()->delete();
    $this->traveler->getApplication()->primaryApplicant()->incomes()->save(
        Income::factory()->make([
            'kind_id' => (string) IncomeKind::PAYGEmployment(),
            'income_situation' => (string) IncomeSituation::current(),
            'start_date' => '2022-08-01',
            'end_date' => null,
            'employment_job_status' => 'Full-Time',
            'lender_wisr_occupation' => Occupation::professional(),
            'lender_wisr_industry' => Industry::technology(),
        ])
    )->application()->associate($this->traveler->getApplication());

    $this->traveler->getApplication()->primaryApplicant()->incomes()->save(
        Income::factory()->make([
            'kind_id' => (string) IncomeKind::childSupport(),
            'income_situation' => (string) IncomeSituation::secondary(),
            'start_date' => '2016-10-02',
            'end_date' => null,
            'employment_job_status' => 'Other Income',
            'gross_annual_income' => null,
        ])
    )->application()->associate($this->traveler->getApplication());

    $this->traveler->getApplication()->primaryApplicant()->incomes()->save(
        Income::factory()->make([
            'kind_id' => (string) IncomeKind::familyTaxBenefit(),
            'income_situation' => (string) IncomeSituation::secondary(),
            'start_date' => '2003-10-02',
            'end_date' => null,
            'employment_job_status' => 'Other Income',
            'gross_annual_income' => null,
        ])
    )->application()->associate($this->traveler->getApplication());

    $employments = Employment::fromPerson(
        $this->traveler->getApplication()->primaryApplicant()
    );

    expect(count($employments))->toEqual(3);
});

it('sets the occupation and industry to home duties when income is unemployed', function () {
    $this->traveler->getApplication()->primaryApplicant()->incomes()->delete();
    $this->traveler->getApplication()->primaryApplicant()->incomes()->save(
        Income::factory()->make([
            'kind_id' => (string) IncomeKind::childSupport(),
            'income_situation' => (string) IncomeSituation::secondary(),
            'start_date' => '2016-10-02',
            'end_date' => null,
            'employment_job_status' => 'Other Income',
            'gross_annual_income' => null,
        ])
    )->application()->associate($this->traveler->getApplication());

    $employment = Employment::fromModel(
        $this->traveler->getApplication()->primaryApplicant()->incomes->first()
    );

    EnumAssertions::assertSameEnum(Occupation::homeDuties(), $employment->occupation);
    EnumAssertions::assertSameEnum(Industry::homeDuties(), $employment->industry);
});

it('should correctly check current payg income if less than three years then return previous payg income', function (): void {
    $this->travelTo('2023-10-27');

    $this->traveler->getApplication()->primaryApplicant()->incomes()->delete();
    $this->traveler->getApplication()->primaryApplicant()->incomes()->save(
        Income::factory()->make([
            'kind_id' => (string) IncomeKind::PAYGEmployment(),
            'income_situation' => (string) IncomeSituation::current(),
            'start_date' => '2022-08-01',
            'end_date' => null,
            'employment_job_status' => 'Full-Time',
            'lender_wisr_occupation' => Occupation::professional(),
            'lender_wisr_industry' => Industry::technology(),
        ])
    )->application()->associate($this->traveler->getApplication());

    $this->traveler->getApplication()->primaryApplicant()->incomes()->save(
        Income::factory()->make([
            'kind_id' => (string) IncomeKind::PAYGEmployment(),
            'income_situation' => (string) IncomeSituation::previous(),
            'start_date' => '2016-10-02',
            'end_date' => null,
            'employment_job_status' => 'Other Income',
            'lender_wisr_occupation' => Occupation::professional(),
            'lender_wisr_industry' => Industry::technology(),
        ])
    )->application()->associate($this->traveler->getApplication());

    $this->traveler->getApplication()->primaryApplicant()->incomes()->save(
        Income::factory()->make([
            'kind_id' => (string) IncomeKind::PAYGEmployment(),
            'income_situation' => (string) IncomeSituation::previous(),
            'start_date' => '2003-10-02',
            'end_date' => null,
            'employment_job_status' => 'Other Income',
            'lender_wisr_occupation' => Occupation::professional(),
            'lender_wisr_industry' => Industry::technology(),
        ])
    )->application()->associate($this->traveler->getApplication());

    $employments = Employment::fromPerson(
        $this->traveler->getApplication()->primaryApplicant()
    );

    $this->assertEquals(3, count($employments));
});

it('should includes no income when employment is less than three years', function () {
    Date::setTestNow('2024-03-14');

    $this->traveler->getApplication()->primaryApplicant()->incomes()->delete();
    $this->traveler->getApplication()->primaryApplicant()->incomes()->save(
        Income::factory()->make([
            'kind_id' => (string) IncomeKind::PAYGEmployment(),
            'income_situation' => (string) IncomeSituation::current(),
            'start_date' => '2023-01-01',
            'end_date' => null,
            'employment_job_status' => 'Full-Time',
            'lender_wisr_occupation' => Occupation::professional(),
            'lender_wisr_industry' => Industry::technology(),
        ])
    )->application()->associate($this->traveler->getApplication());

    $this->traveler->getApplication()->primaryApplicant()->incomes()->save(
        Income::factory()->make([
            'kind_id' => (string) IncomeKind::noIncome(),
            'income_situation' => (string) IncomeSituation::previous(),
            'start_date' => '2019-01-01',
            'end_date' => '2022-12-31',
            'employment_job_status' => 'Other Income',
            'gross_annual_income' => null,
            'no_income_reason' => 'Student',
        ])
    )->application()->associate($this->traveler->getApplication());

    $employments = Employment::fromPerson(
        $this->traveler->getApplication()->primaryApplicant()
    );

    expect($employments)
        ->toHaveCount(2)
        ->{1}->employerName->toBe('Student');
});
