<?php

namespace Tests\Unit\Models;

use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

class IncomeTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    /** @test */
    public function it_identifies_current_income(): void
    {
        $this->assertTrue(
            Income::factory()->currentPaygEmployment()->create()->isCurrent()
        );
    }

    /** @test */
    public function it_identifies_secondary_income(): void
    {
        $this->assertTrue(
            Income::factory()->secondaryPaygEmployment()->create()->isSecondary()
        );
    }

    /** @test */
    public function it_identifies_previous_income(): void
    {
        $this->assertTrue(
            Income::factory()->previousPaygEmployment()->create()->isPrevious()
        );
    }

    /** @test */
    public function it_handles_null_income_situation(): void
    {
        $this->assertFalse(Income::factory()->create(['income_situation' => null])->isCurrent());
        $this->assertFalse(Income::factory()->create(['income_situation' => null])->isSecondary());
        $this->assertFalse(Income::factory()->create(['income_situation' => null])->isPrevious());
    }

    /**
     * @test
     *
     * @dataProvider centreLinksProvider
     */
    public function it_identifies_centre_link(callable $kind, bool $assertion): void
    {
        $this->assertSame($assertion, Income::make(['kind_id' => $kind()])->isCentreLink());
    }

    /** @test */
    public function it_identifies_income_entity_when_kind_not_set(): void
    {
        $income = Income::factory()->make([
            'kind_id' => null,
            'employer_name' => 'Kramerica Industries',
        ]);

        $this->assertSame('Kramerica Industries', $income->entityName());
    }

    /** @test */
    public function it_identifies_self_employed_entity_name(): void
    {
        $income = Income::factory()->selfEmployed()->make([
            'employer_name' => 'Kramerica Industries',
            'business_name' => 'Vandelay Industries',
        ]);

        $this->assertSame('Vandelay Industries', $income->entityName());
    }

    /** @test */
    public function it_identifies_payg_entity_name(): void
    {
        $income = Income::factory()->currentPaygEmployment()->make([
            'employer_name' => 'Kramerica Industries',
        ]);

        $this->assertSame('Kramerica Industries', $income->entityName());
    }

    /** @test */
    public function it_identifies_payg_entity_when_employer_is_null(): void
    {
        $income = Income::factory()->currentPaygEmployment()->make([
            'employer_name' => null,
        ]);

        $this->assertSame(IncomeKind::PAYGEmployment()->label, $income->entityName());
    }

    /**
     * @test
     *
     * @dataProvider paygEmploymentProvider
     */
    public function it_identifies_if_employed(callable $kind, bool $assertion)
    {
        $this->assertSame($assertion, Income::make(['kind_id' => $kind()])->isEmployed());
    }

    /**
     * @test
     *
     * @dataProvider contactPhoneProvider
     */
    public function it_sets_contact_phone_correctly(callable $incomeKind, string $expected): void
    {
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
    }

    /** @test */
    public function it_identifies_centrelink_entity_name(): void
    {
        $income = Income::factory()->centrelink()->make();

        $this->assertSame(IncomeKind::centrelink()->label, $income->entityName());
    }

    /** @test */
    public function it_identifies_entity_name_if_income_is_not_centrelink(): void
    {
        $income = Income::factory()->secondarySuperannuation()->make();

        $this->assertSame($income->employer_name, $income->entityName());
    }

    /** @test */
    public function it_uses_the_person_name_if_self_employed_and_no_business_name(): void
    {
        $income = Income::factory()->selfEmployed()->make(['business_name' => null, 'employer_name' => null]);

        $this->assertEquals($income->people->first->name, $income->entityName());
    }

    /** @test */
    public function it_rounds_up_duration_in_months(): void
    {
        Carbon::setTestNow('2024-01-05');
        $income = Income::factory()->currentPaygEmployment()->make([
            'start_date' => '2023-01-07',
            'end_date' => null,
        ]);

        $this->assertEquals(12, $income->duration_in_months);
    }

    public function centreLinksProvider(): array
    {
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
    }

    public function paygEmploymentProvider(): array
    {
        return [
            'PAYG Employment' => [fn () => IncomeKind::PAYGEmployment(), true],
            'Self Employed' => [fn () => IncomeKind::selfEmployed(), true],
            'Other Income' => [fn () => IncomeKind::otherIncome(), false],
            'Null' => [fn () => null, false],
        ];
    }

    /**
     * @test
     *
     * @dataProvider employerContactPhone
     */
    public function it_identifies_employer_contact_phone(
        ?string $employment_contact_phone,
        ?string $contact_person_direct_mobile,
        ?string $expected,
    ): void {
        $this->assertSame($expected, Income::factory()->make([
            'employment_contact_phone' => $employment_contact_phone,
            'contact_person_direct_mobile' => $contact_person_direct_mobile,
        ])->employer_contact_phone);
    }

    /**
     * @test
     *
     * @dataProvider monthsProvider
     */
    public function it_computes_correctly_the_employment_active_ages(
        string $start,
        string $end,
        int $expectedMonths
    ): void {
        Date::setTestNow('2023-06-08');

        $income = Income::factory()->make([
            'start_date' => $start,
            'end_date' => $end,
        ]);

        $this->assertSame($expectedMonths, $income->months_active);
    }

    /**
     * @test
     *
     * @dataProvider noIncomeProvider
     */
    public function it_identifies_if_no_income(callable $kind, bool $assertion)
    {
        $this->assertSame($assertion, Income::make(['kind_id' => $kind()])->isNoIncome());
    }

    /**
     * @test
     *
     * @dataProvider applicantTypeProvider
     */
    public function it_identifies_owner_if_person_is_applicant(string $applicantType, bool $assertion): void
    {
        $income = Income::factory()->centrelink()
            ->has(Person::factory()->{$applicantType}())
            ->create();

        $this->assertSame($assertion, $income->isApplicantOwner());
    }

    /**
     * @test
     *
     * @dataProvider abnProvider
     */
    public function it_correctly_sets_abn(string $abn)
    {
        $this->assertSame('89105230019', Income::factory()->create(['abn' => $abn])->abn);
    }

    /**
     * @test
     *
     * @dataProvider abnProvider
     */
    public function it_formats_existing_abn_records(string $abn)
    {
        $this->assertSame('89105230019', Income::make()->setRawAttributes([
            'abn' => $abn,
        ])->abn);
    }

    /**
     * @test
     *
     * @dataProvider secondaryIncomeProvider
     */
    public function it_identifies_non_employed_secondary_incomes(callable $incomeKind, bool $expected): void
    {
        $this->assertSame($expected, Income::make([
            'kind_id' => $incomeKind(),
            'income_situation' => 'Secondary',
        ])->isSecondaryNonEmployed());
    }

    /**
     * @test
     *
     * @dataProvider incomeAmountProvider
     */
    public function it_returns_correct_value_if_centrelink(
        callable $incomeKind,
        float $expected,
    ): void {
        $this->assertSame($expected, Income::make([
            'kind_id' => $incomeKind(),
            'gross_annual_income' => 100,
            'benefit_amount' => 200,
        ])->income_amount);
    }

    /**
     * @test
     *
     * @dataProvider incomeAmountProvider
     */
    public function it_returns_zero_if_benefit_and_gross_is_null(): void
    {
        $this->assertSame(0, Income::make([
            'kind_id' => IncomeKind::PAYGEmployment(),
            'gross_annual_income' => 0,
            'benefit_amount' => 0,
        ])->income_amount);
    }

    public function employerContactPhone(): array
    {
        return [
            'Employment Contact Phone is Not Empty' => ['0484371494', '1800', '0484371494'],
            'Employment Contact Phone is Empty' => [null, '1800', '1800'],
            'Both NULL values' => [null, null, null],
        ];
    }

    public function monthsProvider(): iterable
    {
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
    }

    public function contactPhoneProvider(): iterable
    {
        yield 'PAYG Employment' => [fn () => IncomeKind::PAYGEmployment(), '1300989493'];
        yield 'Self Employed' => [fn () => IncomeKind::selfEmployed(), '0413688492'];
    }

    public function noIncomeProvider(): array
    {
        return [
            'No Income' => [fn () => IncomeKind::noIncome(), true],
            'Age Pension' => [fn () => IncomeKind::agePension(), false],
            'Other Income' => [fn () => IncomeKind::otherIncome(), false],
            'Null' => [fn () => null, false],
        ];
    }

    public function applicantTypeProvider(): array
    {
        return [
            'Primary Applicant' => ['applicant', true],
            'NBS' => ['nonBorrowingSpouse', false],
            'Secondary Applicant' => ['nonPrimaryApplicant', true],
        ];
    }

    public function abnProvider(): iterable
    {
        yield 'No spaces' => ['89105230019'];
        yield 'With spaces in between' => ['89 105 230 019'];
        yield 'With front spaces' => [' 89 105230019'];
        yield 'With back spaces' => ['89 105230 019 '];
        yield 'With non-numeric values' => [' ab89 cde 105 fg230 019hi j'];
    }

    public function secondaryIncomeProvider(): iterable
    {
        yield 'PAYG Employment' => [fn () => IncomeKind::PAYGEmployment(), false];
        yield 'Self Employed' => [fn () => IncomeKind::selfEmployed(), false];
        yield 'Other Income' => [fn () => IncomeKind::otherIncome(), true];
        yield 'Rental Income' => [fn () => IncomeKind::rentalIncome(), true];
        yield 'Age Pension' => [fn () => IncomeKind::agePension(), true];
    }

    public function incomeAmountProvider(): iterable
    {
        yield 'PAYG Employment' => [fn () => IncomeKind::PAYGEmployment(), 100];
        yield 'Age Pension' => [fn () => IncomeKind::agePension(), 200];
    }
}
