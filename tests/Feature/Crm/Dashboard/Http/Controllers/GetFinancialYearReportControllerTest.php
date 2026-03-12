<?php

declare(strict_types=1);

use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

it('returns the financial year report', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.financial-year'))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveKeys(['newDeals', 'settlements', 'amountFinanced', 'commission'])
            ->newDeals->toHaveKeys(['categories', 'series'])
            ->newDeals->categories->toBeArray()
            ->newDeals->series->toBeArray()
            ->settlements->toHaveKeys(['categories', 'series'])
            ->settlements->categories->toBeArray()
            ->settlements->series->toBeArray()
            ->amountFinanced->toHaveKeys(['categories', 'series'])
            ->amountFinanced->categories->toBeArray()
            ->amountFinanced->series->toBeArray()
            ->commission->toHaveKeys(['categories', 'series'])
            ->commission->categories->toBeArray()
            ->commission->series->toBeArray()
        );
});

it('accepts an optional list of accessible user ids', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.financial-year', [
            'userIds' => [$user->id],
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveKeys(['newDeals', 'settlements', 'amountFinanced', 'commission'])
            ->newDeals->toHaveKeys(['categories', 'series'])
        );
});

it('rejects user ids that do not exist', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.financial-year', [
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
        ->getJson(route('api.v2.crm-dashboard.business.financial-year', [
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
        ->getJson(route('api.v2.crm-dashboard.business.financial-year', [
            'userIds' => 'not-an-array',
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['userIds']);
});
