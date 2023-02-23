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
            factory(Income::class)->states('current-payg-employment')->create()->isCurrent()
        );
    }

    /** @test */
    public function it_identifies_secondary_income()
    {
        $this->assertTrue(
            factory(Income::class)->states('secondary-payg-employment')->create()->isSecondary()
        );
    }

    /** @test */
    public function it_identifies_previous_income()
    {
        $this->assertTrue(
            factory(Income::class)->states('previous-payg-employment')->create()->isPrevious()
        );
    }

    /** @test */
    public function it_handles_null_income_situation()
    {
        $this->assertFalse(factory(Income::class)->create(['income_situation' => null])->isCurrent());
        $this->assertFalse(factory(Income::class)->create(['income_situation' => null])->isSecondary());
        $this->assertFalse(factory(Income::class)->create(['income_situation' => null])->isPrevious());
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
}
