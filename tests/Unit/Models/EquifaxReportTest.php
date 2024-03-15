<?php

declare(strict_types=1);

use App\Models\Application\EquifaxReport;
use App\Models\Application\Group;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Models');

it('ensure proper encryption for xml', function () {
    $user = User::factory()->active()->create();
    tap(Group::factory()->canUseEquifax()->create(), function ($group) use ($user) {
        $user->groups()->attach($group);
        $user->defaultGroup()->associate($group);
    });

    $equifax = EquifaxReport::factory()->create([
        'user_id' => $user->id,
        'group_id' => $user->defaultGroup->id,
    ]);

    $requestPath = base_path('tests/fixtures/xml/equifax/equifax-report-request.xml');
    $responsePath = base_path('tests/fixtures/xml/equifax/equifax-report-response.xml');

    expect($equifax->request)->toBe(file_get_contents($requestPath));
    expect($equifax->response)->toBe(file_get_contents($responsePath));
});
