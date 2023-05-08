<?php

namespace Tests\Unit;

use App\Models\Application\Income;
use Tests\TenantedTestCase;

class IncomeTest extends TenantedTestCase
{
    /** @test */
    public function it_handles_null_income_situation(): void
    {
        $this->assertFalse(Income::factory()->create(['income_situation' => null])->isCurrent());
        $this->assertFalse(Income::factory()->create(['income_situation' => null])->isSecondary());
        $this->assertFalse(Income::factory()->create(['income_situation' => null])->isPrevious());
    }
}
