<?php

declare(strict_types=1);

use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

it('returns the conversion rates report', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.conversion-rates'))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->categories->toEqual([
                'New to Settled',
                'New to Review',
                'Review to Submitted',
                'Approved to Settled',
            ])
            ->series->toHaveCount(1)
            ->series->{0}->values->toEqual([
                0,
                0,
                0,
                0,
            ])
        );
});

it('accepts an optional list of accessible user ids', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.conversion-rates', [
            'userIds' => [$user->id],
        ]))
        ->assertOk();
});

it('rejects user ids that do not exist', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.conversion-rates', [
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
        ->getJson(route('api.v2.crm-dashboard.business.conversion-rates', [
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
        ->getJson(route('api.v2.crm-dashboard.business.conversion-rates', [
            'userIds' => 'not-an-array',
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['userIds']);
});
