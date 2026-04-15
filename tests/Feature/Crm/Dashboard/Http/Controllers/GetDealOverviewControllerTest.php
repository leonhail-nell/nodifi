<?php

declare(strict_types=1);

use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Enums\Platform;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

it('returns the deal overview report', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.deal-overview', [
            'from' => '2025-01-01',
            'to' => '2025-12-31',
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveKeys(['newDeals', 'dealOverview'])
            ->newDeals->toHaveKeys(['categories', 'series'])
            ->dealOverview->toHaveKeys(['categories', 'series'])
        );
});

it('accepts an optional list of accessible user ids', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.deal-overview', [
            'userIds' => [$user->id],
            'from' => '2025-01-01',
            'to' => '2025-12-31',
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveKeys(['newDeals', 'dealOverview'])
        );
});

it('rejects user ids that do not exist', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.deal-overview', [
            'userIds' => ['non-existent-id'],
            'from' => '2025-01-01',
            'to' => '2025-12-31',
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
        ->getJson(route('api.v2.crm-dashboard.business.deal-overview', [
            'userIds' => [$inaccessibleUser->id],
            'from' => '2025-01-01',
            'to' => '2025-12-31',
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['userIds.0']);
});

it('rejects userIds when it is not an array', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.deal-overview', [
            'userIds' => 'not-an-array',
            'from' => '2025-01-01',
            'to' => '2025-12-31',
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['userIds']);
});

it('requires a from date', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.deal-overview', [
            'to' => '2025-12-31',
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['from']);
});

it('requires a to date', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.deal-overview', [
            'from' => '2025-01-01',
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['to']);
});

it('rejects an invalid from date', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.deal-overview', [
            'from' => 'not-a-date',
            'to' => '2025-12-31',
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['from']);
});

it('rejects an invalid to date', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.deal-overview', [
            'from' => '2025-01-01',
            'to' => 'not-a-date',
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['to']);
});

it('rejects a to date that is before the from date', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.deal-overview', [
            'from' => '2025-12-31',
            'to' => '2025-01-01',
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['to']);
});

it('restricts non group app manager to their own deals when on the introducer dashboard', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    $brokerGroup = $user->defaultGroup;

    $otherBroker = User::factory()->create([
        'default_group_id' => $brokerGroup->id,
    ]);
    $otherBroker->groups()->attach($brokerGroup);

    $partnerGroup = Group::factory()->create([
        'name' => 'Partner Group',
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['introducer_group_id' => $partnerGroup->id]);

    $partnerUser = User::factory()
        ->create(['default_group_id' => $partnerGroup->id]);

    // 2 applications owned by the authenticated user.
    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(2)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $partnerUser->id,
        ]);

    // 3 applications owned by another broker — should be excluded.
    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(3)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $otherBroker->id,
            'referred_by_id' => $partnerUser->id,
        ]);

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.deal-overview', [
            'from' => '2020-01-01',
            'to' => '2030-12-31',
            'introducerType' => IntroducerFilterType::PrivateIntroducer->value,
            'groupByIntroducer' => true,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->newDeals->series->{0}->total->toBe(2)
        );
});
