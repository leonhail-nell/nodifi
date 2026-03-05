<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

it('returns the active deals report', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    Application::factory()->count(2)->create([
        'group_id' => $user->defaultGroup->id,
        'owner_user_id' => $user->id,
    ]);

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.active-deals'))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveKeys(['categories', 'series'])
            ->categories->toBeArray()
            ->series->toBeArray()
            ->series->{0}->toHaveKeys(['values', 'total'])
        );
});

it('accepts an optional list of accessible user ids', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.active-deals', [
            'userIds' => [$user->id],
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveKeys(['categories', 'series'])
        );
});

it('rejects user ids that do not exist', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.active-deals', [
            'userIds' => ['non-existent-id'],
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['userIds.0']);
});

it('rejects user ids that are not accessible to the authenticated user', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    $inaccessibleUser = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.active-deals', [
            'userIds' => [$inaccessibleUser->id],
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['userIds.0']);
});

it('rejects userIds when it is not an array', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.active-deals', [
            'userIds' => 'not-an-array',
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['userIds']);
});
