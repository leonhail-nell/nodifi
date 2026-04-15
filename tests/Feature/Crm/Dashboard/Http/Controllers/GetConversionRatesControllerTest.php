<?php

declare(strict_types=1);

use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Enums\Platform;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Values\ApplicationStatus;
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

    // Settled deal owned by the authenticated user.
    $ownDeal = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $partnerUser->id,
        ]);
    $ownDeal->update(['status' => ApplicationStatus::closedWon()]);

    // Settled deal owned by another broker — should be excluded for non-GAM.
    $otherDeal = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $otherBroker->id,
            'referred_by_id' => $partnerUser->id,
        ]);
    $otherDeal->update(['status' => ApplicationStatus::closedWon()]);

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.conversion-rates', [
            'introducerType' => IntroducerFilterType::PrivateIntroducer->value,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            // Non-GAM sees only their 1 settled deal: 100% new-to-settled.
            ->series->{0}->values->{0}->toEqual(1.0)
        );
});
