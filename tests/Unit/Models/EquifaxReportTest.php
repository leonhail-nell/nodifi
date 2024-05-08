<?php

declare(strict_types=1);

use App\Models\Application\EquifaxReport;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Models');

it('ensure proper encryption for xml', function () {
    $user = User::factory()->withDefaultGroup([
        'settings' => [
            'canUseEquifax' => true,
        ],
    ])->active()->create();

    $equifax = $user->equifaxReports()->save(
        EquifaxReport::factory()->make([
            'user_id' => $user->id,
        ])->group()->associate($user->defaultGroup)
    );

    expect($equifax)
        ->request->toBe($this->xmlFixture('equifax/equifax-report-request'))
        ->getRawOriginal('request')->not->toBe($this->xmlFixture('equifax/equifax-report-request'))
        ->response->toBe($this->xmlFixture('equifax/equifax-report-response'))
        ->getRawOriginal('response')->not->toBe($this->xmlFixture('equifax/equifax-report-response'));
});
