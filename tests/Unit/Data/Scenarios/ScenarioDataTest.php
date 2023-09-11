<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Scenarios;

use App\Data\Scenarios\ScenarioData;
use App\Enums\YesNo;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

/**
 * @group Scenarios
 */
class ScenarioDataTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_build_a_scenario_object(): void
    {
        $scenario = Application::factory()->withOwner()->scenario()->create();
        $scenario->leads->first()->update([
            'name' => 'Test Scenario',
            'finance_for_business_purposes' => YesNo::No->value,
        ]);

        $this->assertInstanceOf(ScenarioData::class, ScenarioData::from($scenario));
    }

    /**
     * @test
     */
    public function it_build_a_scenario_with_missing_data(): void
    {
        $scenario = Application::factory()->withOwner()->scenario()->create();
        $scenario->leads->first()->update([
            'name' => null,
            'finance_for_business_purposes' => null,
        ]);

        $this->assertInstanceOf(ScenarioData::class, ScenarioData::from($scenario));
    }
}
