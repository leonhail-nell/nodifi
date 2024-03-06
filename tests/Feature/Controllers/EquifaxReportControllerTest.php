<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers;

use App\Equifax\Enums\FormRequest\ReportType;
use App\Models\Application\EquifaxReport;
use App\Models\Application\Group;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax');

it('disallows users with disabled equifax settings', function () {
    Passport::actingAs(($user = $this->resolveActor('user')));
    $user->groups()->delete();

    tap(Group::factory()->cannotUseEquifax()->create(), function ($group) use ($user) {
        $user->groups()->attach($group);
    });

    $this
        ->getJson(route('api.v2.equifax-reports.index'))
        ->assertForbidden();
});

it('can access equifax if equifax enabled', function () {
    Passport::actingAs(($user = $this->resolveActor('user')));
    $user->groups()->delete();

    tap(Group::factory()->canUseEquifax()->create(), function ($group) use ($user) {
        $user->groups()->attach($group);
    });

    EquifaxReport::factory()->create([
        'user_id' => $user->id,
        'group_id' => $user->groups()->first()->id,
        'description' => 'For equifax user',
    ]);

    $nonEquifaxUser = User::factory()->create();
    tap(Group::factory()->canUseEquifax()->create(), function ($group) use ($nonEquifaxUser) {
        $nonEquifaxUser->groups()->attach($group);
    });

    EquifaxReport::factory()->create([
        'user_id' => $nonEquifaxUser->id,
        'group_id' => $nonEquifaxUser->groups()->first()->id,
    ]);

    $response = $this
        ->getJson(route('api.v2.equifax-reports.index'))
        ->assertOk();

    expect($user->equifaxReports()->exists())->toBeTrue();
    expect($response->json())->toHaveLength(1);
    expect($response->json()[0]['description'])->toBe('For equifax user');
});

it('can request for new seeker report', function () {
    Passport::actingAs(($user = $this->resolveActor('user')));
    $user->groups()->delete();

    tap(Group::factory()->canUseEquifax()->create(), function ($group) use ($user) {
        $user->groups()->attach($group);
    });

    expect($user->equifaxReports()->exists())->toBeFalse();

    $response = $this
        ->postJson(route('api.v2.equifax-reports.store'), [
            'report_type' => ReportType::WhatIf,
            'description' => 'I have made this',
        ])
        ->assertCreated();

    expect($user->equifaxReports()->exists())->toBeTrue();
    expect($user->equifaxReports)->toHaveCount(1);
});
