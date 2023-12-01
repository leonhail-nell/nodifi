<?php

namespace Tests\Unit\Lenders\Wisr\Mapping\RateEstimate;

use App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate\Employment;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\Lookups\Wisr\EmploymentStatus;
use App\Nodifi\Enum\Values\Lookups\Wisr\Industry;
use App\Nodifi\Enum\Values\Lookups\Wisr\Occupation;
use Illuminate\Support\Facades\Date;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class EmploymentTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_employment_object(): void
    {
        $this->assertMatchesJsonSnapshot(
            Employment::fromModel(
                $this->traveler->getApplication()->getPrimaryPerson()->incomes->first(),
            )->toArray()
        );
    }

    /** @test */
    public function it_handles_null_industry_in_previous_employment(): void
    {
        $income = $this->traveler->getApplication()->getPrimaryPerson()->incomes->first->isPrevious();
        $income->update([
            'lender_wisr_industry' => null,
        ]);

        $this->assertSame('', Employment::fromModel($income)->toArray()['industry']);
    }

    /** @test */
    public function it_correctly_sets_employment_status_when_unemployed(): void
    {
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

        $this->assertSame('unemployed', $employment['employmentStatus']);
    }

    /** @test */
    public function it_includes_centrelink_income_as_the_current_income(): void
    {
        $this->traveler->getApplication()->getPrimaryPerson()->incomes()->delete();
        $this->traveler->getApplication()->getPrimaryPerson()->incomes()->save(
            Income::factory()->centrelink()->make([
                'income_situation' => (string) IncomeSituation::current(),
                'net_monthly_amount' => null,
                'benefit_amount' => 1234.0,
                'income_period' => 'Monthly',
                'start_date' => '2016-08-01',
                'end_date' => null,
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

        $this->assertSame(IncomeKind::centrelink()->label, $employment['employerName']);
        $this->assertSame('unemployed', $employment['employmentStatus']);
        $this->assertSame('08/2016', $employment['startDate']);
    }

    /** @test */
    public function it_sets_not_gainfully_employed_as_unemployed(): void
    {
        $this->traveler->getApplication()->getPrimaryPerson()->incomes()->delete();
        $this->traveler->getApplication()->getPrimaryPerson()->incomes()->save(
            Income::factory()->make([
                'kind_id' => (string) IncomeKind::otherIncome(),
                'income_situation' => (string) IncomeSituation::current(),
                'start_date' => '2016-08-01',
                'end_date' => null,
                'employer_name' => 'Other Income',
                'employment_job_status' => 'Not Gainfully Employed',
            ])
        )->application()->associate($this->traveler->getApplication());

        $employment = Employment::fromModel(
            $this->traveler->getApplication()->getPrimaryPerson()->incomes->first()
        )->toArray();

        $this->assertSame('unemployed', $employment['employmentStatus']);
    }

    /** @test */
    public function it_sets_applicant_phone_when_self_employed(): void
    {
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

        $this->assertSame('0212345678', $employment['employerPhone']);
    }

    /** @test */
    public function it_sets_other_income_as_unemployed(): void
    {
        $this->traveler->getApplication()->getPrimaryPerson()->incomes()->delete();
        $this->traveler->getApplication()->getPrimaryPerson()->incomes()->save(
            Income::factory()->make([
                'kind_id' => (string) IncomeKind::superannuation(),
                'income_situation' => (string) IncomeSituation::current(),
                'start_date' => '2016-08-01',
                'end_date' => null,
                'employment_job_status' => 'Other Income',
                'gross_annual_income' => null,
            ])
        )->application()->associate($this->traveler->getApplication());

        $employment = Employment::fromModel(
            $this->traveler->getApplication()->getPrimaryPerson()->incomes->first()
        );

        EnumAssertions::assertSameEnum(EmploymentStatus::unemployed(), $employment->employmentStatus);
    }

    /** @test */
    public function it_excludes_no_income(): void
    {
        $this->traveler->getApplication()->primaryApplicant()->incomes()->delete();
        $this->traveler->getApplication()->primaryApplicant()->incomes()->save(
            Income::factory()->make([
                'kind_id' => (string) IncomeKind::superannuation(),
                'income_situation' => (string) IncomeSituation::current(),
                'start_date' => '2016-08-01',
                'end_date' => null,
                'employment_job_status' => 'Other Income',
                'gross_annual_income' => null,
            ])
        )->application()->associate($this->traveler->getApplication());

        $this->traveler->getApplication()->primaryApplicant()->incomes()->save(
            Income::factory()->make([
                'kind_id' => (string) IncomeKind::noIncome(),
                'income_situation' => (string) IncomeSituation::previous(),
                'start_date' => '2016-08-02',
                'end_date' => '2014-08-01',
                'employment_job_status' => 'Other Income',
                'gross_annual_income' => null,
            ])
        )->application()->associate($this->traveler->getApplication());

        $employments = Employment::fromPerson(
            $this->traveler->getApplication()->primaryApplicant()
        );

        $this->assertEquals(1, count($employments));
    }

    /** @test */
    public function it_should_only_includes_employed_type_for_secondary_income(): void
    {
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

        $this->assertEquals(2, count($employments));
    }

    /** @test */
    public function it_should_includes_secondary_income_when_employment_is_less_than_three_years(): void
    {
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

        $this->assertEquals(3, count($employments));
    }

    /** @test */
    public function it_should_excludes_secondary_and_previous_income_when_it_has_three_years_employment(): void
    {
        Date::setTestNow('2023-10-27');

        $this->traveler->getApplication()->primaryApplicant()->incomes()->delete();
        $this->traveler->getApplication()->primaryApplicant()->incomes()->save(
            Income::factory()->make([
                'kind_id' => (string) IncomeKind::PAYGEmployment(),
                'income_situation' => (string) IncomeSituation::current(),
                'start_date' => '2013-07-01',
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
                'start_date' => '2020-04-01',
                'end_date' => null,
                'employment_job_status' => 'Other Income',
                'gross_annual_income' => null,
            ])
        )->application()->associate($this->traveler->getApplication());

        $this->traveler->getApplication()->primaryApplicant()->incomes()->save(
            Income::factory()->make([
                'kind_id' => (string) IncomeKind::PAYGEmployment(),
                'income_situation' => (string) IncomeSituation::previous(),
                'start_date' => '2022-08-01',
                'end_date' => '2023-07-02',
                'employment_job_status' => 'Full-Time',
                'lender_wisr_occupation' => Occupation::professional(),
                'lender_wisr_industry' => Industry::technology(),
            ])
        )->application()->associate($this->traveler->getApplication());

        $employments = Employment::fromPerson(
            $this->traveler->getApplication()->primaryApplicant()
        );

        $this->assertEquals(1, count($employments));
    }
}
