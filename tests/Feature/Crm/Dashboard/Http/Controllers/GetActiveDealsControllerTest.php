<?php

declare(strict_types=1);

use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Enums\Platform;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Crm\Organisation;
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

it('defaults to partner groups when introducer type is private introducer and no introducer group ids are set', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    $brokerGroup = $user->defaultGroup;

    $partnerGroup = Group::factory()->create([
        'name' => 'Partner Group',
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'introducer_group_id' => $partnerGroup->id,
        ]);

    $partnerUser = User::factory()
        ->create(['default_group_id' => $partnerGroup->id]);

    // These 3 applications are referred via the partner group and should appear.
    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(3)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $partnerUser->id,
        ]);

    // These direct applications have no introducer and should be excluded.
    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(2)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $user->id,
        ]);

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.active-deals', [
            'introducerType' => IntroducerFilterType::PrivateIntroducer->value,
            'groupByIntroducer' => true,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->categories->toContain('Partner Group')
            ->series->{0}->total->toBe(3)
        );
});

it('defaults to afx groups when introducer type is afx and no introducer group ids are set', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    $brokerGroup = $user->defaultGroup;

    $afxGroup = Group::factory()
        ->afx()
        ->create(['name' => 'AFX Group']);

    $referralHub = ReferralHub::factory()
        ->open()
        ->create(['group_id' => $brokerGroup->id]);

    ReferralHubAgreement::factory()->create([
        'referral_hub_id' => $referralHub->id,
        'group_id' => $afxGroup->id,
    ]);

    $afxUser = User::factory()
        ->create(['default_group_id' => $afxGroup->id]);

    // These 2 applications are referred via the AFX group and should appear.
    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(2)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $afxUser->id,
        ]);

    // These partner-referred applications should be excluded from the AFX filter.
    $partnerGroup = Group::factory()->create([
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    $partnerUser = User::factory()
        ->create(['default_group_id' => $partnerGroup->id]);

    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(3)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $partnerUser->id,
        ]);

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.active-deals', [
            'introducerType' => IntroducerFilterType::Afx->value,
            'groupByIntroducer' => true,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->categories->toContain('AFX Group')
            ->series->{0}->total->toBe(2)
        );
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

    // 3 applications owned by another broker in the same group — should be excluded.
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
        ->getJson(route('api.v2.crm-dashboard.business.active-deals', [
            'introducerType' => IntroducerFilterType::PrivateIntroducer->value,
            'groupByIntroducer' => true,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->series->{0}->total->toBe(2)
        );
});

it('defaults to both afx and partner groups when no introducer type and no introducer group ids are set', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    $brokerGroup = $user->defaultGroup;

    // Set up an AFX group via a referral hub agreement.
    $afxGroup = Group::factory()
        ->afx()
        ->create(['name' => 'AFX Group']);

    $referralHub = ReferralHub::factory()
        ->open()
        ->create(['group_id' => $brokerGroup->id]);

    ReferralHubAgreement::factory()->create([
        'referral_hub_id' => $referralHub->id,
        'group_id' => $afxGroup->id,
    ]);

    $afxUser = User::factory()
        ->create(['default_group_id' => $afxGroup->id]);

    // Set up a partner group.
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

    // 2 applications referred via AFX, 3 via partner group.
    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(2)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $afxUser->id,
        ]);

    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(3)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $partnerUser->id,
        ]);

    actingAs($user)
        ->getJson(route('api.v2.crm-dashboard.business.active-deals', [
            'groupByIntroducer' => true,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->categories->toContain('AFX Group')
            ->categories->toContain('Partner Group')
            ->series->{0}->total->toBe(5)
        );
});
