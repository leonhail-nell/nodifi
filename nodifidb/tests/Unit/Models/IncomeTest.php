<?php

namespace Tests\Unit\Models;

use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds\Income as KindsIncome;
use Tests\TenantedTestCase;

class IncomeTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_current_income()
    {
        $this->assertTrue(
            Income::factory()->currentPaygEmployment()->create()->isCurrent()
        );
    }

    /** @test */
    public function it_identifies_secondary_income()
    {
        $this->assertTrue(
            Income::factory()->secondaryPaygEmployment()->create()->isSecondary()
        );
    }

    /** @test */
    public function it_identifies_previous_income()
    {
        $this->assertTrue(
            Income::factory()->previousPaygEmployment()->create()->isPrevious()
        );
    }

    /** @test */
    public function it_handles_null_income_situation()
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
    public function it_identifies_centre_link(callable $kind, bool $assertion)
    {
        $this->assertSame($assertion, Income::make(['kind_id' => $kind()])->isCentreLink());
    }

    /** @test */
    public function it_identifies_income_entity_when_kind_not_set()
    {
        $income = Income::factory()->make([
            'kind_id' => null,
            'employer_name' => 'Kramerica Industries',
        ]);

        $this->assertSame('Kramerica Industries', $income->entityName());
    }

    /** @test */
    public function it_identifies_self_employed_entity_name()
    {
        $income = Income::factory()->selfEmployed()->make([
            'employer_name' => 'Kramerica Industries',
            'business_name' => 'Vandelay Industries',
        ]);

        $this->assertSame('Vandelay Industries', $income->entityName());
    }

    /** @test */
    public function it_identifies_payg_entity_name()
    {
        $income = Income::factory()->currentPaygEmployment()->make([
            'employer_name' => 'Kramerica Industries',
        ]);

        $this->assertSame('Kramerica Industries', $income->entityName());
    }

    /** @test */
    public function it_identifies_payg_entity_when_employer_is_null()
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
    public function it_identifies_payg_employment(callable $kind, bool $assertion)
    {
        $this->assertSame($assertion, Income::make(['kind_id' => $kind()])->isPAYGEmployment());
    }

    public function centreLinksProvider(): array
    {
        return [
            'Age Pension' => [fn () => KindsIncome::agePension(), true],
            'Carer Allowance' => [fn () => KindsIncome::carerAllowance(), true],
            'Child Care Benefit' => [fn () => KindsIncome::childCareBenefit(), true],
            'Defence Service Pension' => [fn () => KindsIncome::defenceServicePension(), true],
            'Disability Support Pension' => [fn () => KindsIncome::disabilitySupportPension(), true],
            'Family Allowance' => [fn () => KindsIncome::familyAllowance(), true],
            'Family Tax Benefit' => [fn () => KindsIncome::familyTaxBenefit(), true],
            'Newstart' => [fn () => KindsIncome::newstart(), true],
            'Other Benefits' => [fn () => KindsIncome::otherBenefits(), true],
            'Parenting Payments' => [fn () => KindsIncome::parentingPayments(), true],
            'Widows Allowance' => [fn () => KindsIncome::widowsAllowance(), true],
            'Youth Allowance' => [fn () => KindsIncome::youthAllowance(), true],
            'Child Support' => [fn () => KindsIncome::childSupport(), false],
            'Null' => [fn () => null, false],
        ];
    }

    public function paygEmploymentProvider(): array
    {
        return [
            'PAYG Employment' => [fn () => KindsIncome::PAYGEmployment(), true],
            'Self Employed' => [fn () => KindsIncome::selfEmployed(), true],
            'Other Income' => [fn () => KindsIncome::otherIncome(), false],
            'Null' => [fn () => null, false],
        ];
    }
}
