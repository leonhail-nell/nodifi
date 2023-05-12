<?php

namespace Tests\Unit\Models;

use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use Tests\TenantedTestCase;

class IncomeTest extends TenantedTestCase
{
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

        $this->assertNull($income->entityName());
    }

    /**
     * @test
     *
     * @dataProvider paygEmploymentProvider
     */
    public function it_identifies_payg_employment(callable $kind, bool $assertion): void
    {
        $this->assertSame($assertion, Income::make(['kind_id' => $kind()])->isPAYGEmployment());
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

    public function employerContactPhone(): array
    {
        return [
            'Employment Contact Phone is Not Empty' => ['0484371494', '1800', '0484371494'],
            'Employment Contact Phone is Empty' => [null, '1800', '1800'],
            'Both NULL values' => [null, null, null],
        ];
    }
}
