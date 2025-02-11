<?php

declare(strict_types=1);

use App\Data\Scenarios\ScenarioData;
use App\Enums\YesNo;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('build a scenario object', function () {
    $scenario = Application::factory()->withOwner()->scenario()->create();
    $scenario->leads->first()->update([
        'name' => 'Test Scenario',
        'finance_for_business_purposes' => YesNo::No->value,
    ]);

    expect(ScenarioData::from($scenario))->toBeInstanceOf(ScenarioData::class);
});

it('build a scenario with missing data', function () {
    $scenario = Application::factory()->withOwner()->scenario()->create();
    $scenario->leads->first()->update([
        'name' => null,
        'finance_for_business_purposes' => null,
    ]);

    expect(ScenarioData::from($scenario))->toBeInstanceOf(ScenarioData::class);
});
