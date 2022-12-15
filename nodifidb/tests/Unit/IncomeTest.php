<?php

namespace Tests\Unit;

use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class IncomeTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_current_income()
    {
        $this->assertTrue(
            FactoryHelpers::factory('incomes')->states('current-payg-employment')->create()->isCurrent()
        );
    }

    /** @test */
    public function it_identifies_secondary_income()
    {
        $this->assertTrue(
            FactoryHelpers::factory('incomes')->states('secondary-payg-employment')->create()->isSecondary()
        );
    }

    /** @test */
    public function it_identifies_previous_income()
    {
        $this->assertTrue(
            FactoryHelpers::factory('incomes')->states('previous-payg-employment')->create()->isPrevious()
        );
    }

    /** @test */
    public function it_handles_null_income_situation()
    {
        $this->assertFalse(FactoryHelpers::factory('incomes')->create(['income_situation' => null])->isCurrent());
        $this->assertFalse(FactoryHelpers::factory('incomes')->create(['income_situation' => null])->isSecondary());
        $this->assertFalse(FactoryHelpers::factory('incomes')->create(['income_situation' => null])->isPrevious());
    }
}
