<?php

declare(strict_types=1);

use App\Crm\Actions\Reports\ActiveDealsReport;
use App\Enums\Leads\Source;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('returns grouped active deals', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    Application::factory()
        ->consumerIndividual()
        ->afterCreating(fn ($application) => $application->leads()->save(Lead::factory()->create(['source' => Source::PaidGoogle])))
        ->submitted()
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ])
        ->createMany(4);

    Application::factory()
        ->consumerIndividual()
        ->afterCreating(fn ($application) => $application->leads()->save(Lead::factory()->create(['source' => Source::PaidFacebook])))
        ->submitted()
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ])
        ->createMany(3);

    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(2)
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);

    $report = app(ActiveDealsReport::class)->__invoke($user->defaultGroup);

    expect($report)->toEqualCanonicalizing([
        ['Paid - Google', 4],
        ['Paid - Facebook', 3],
        ['No Lead Source', 2],
    ]);
});

it('filters active deals by broker', function () {
    $user1 = User::factory()
        ->newcrm()
        ->create();

    $user2 = User::factory()
        ->create([
            'default_group_id' => $user1->default_group_id,
        ]);

    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(4)
        ->create([
            'group_id' => $user1->defaultGroup->id,
            'owner_user_id' => $user1->id,
        ]);

    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(3)
        ->create([
            'group_id' => $user2->defaultGroup->id,
            'owner_user_id' => $user2->id,
        ]);

    $report = app(ActiveDealsReport::class)->__invoke($user1->defaultGroup, collect([$user2]));

    expect($report)->toEqual([
        ['No Lead Source', 3],
    ]);
});

it('filters active deals by broker when used with introducer groups', function () {
    $brokerUser = User::factory()
        ->newcrm()
        ->create();

    $brokerGroup = $brokerUser->defaultGroup;
    $otherBrokerUser = User::factory()->create(['default_group_id' => $brokerGroup->id]);

    $introducerGroup = Group::factory()->create(['name' => 'Introducer A']);
    $introducerUser = User::factory()->create(['default_group_id' => $introducerGroup->id]);

    // 3 applications owned by brokerUser, referred by introducer.
    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(3)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_by_id' => $introducerUser->id,
        ]);

    // 2 applications owned by otherBrokerUser, referred by the same introducer — should be excluded.
    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(2)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $otherBrokerUser->id,
            'referred_by_id' => $introducerUser->id,
        ]);

    $report = app(ActiveDealsReport::class)->__invoke(
        $brokerGroup,
        collect([$brokerUser]),
        collect([$introducerGroup]),
        groupByIntroducer: true,
    );

    expect($report)->toEqual([
        ['Introducer A', 3],
    ]);
});

it('filters active deals by introducer group, not grouped by introducer', function () {
    $brokerUser = User::factory()->newcrm()->create();
    $brokerGroup = $brokerUser->defaultGroup;

    $introducerGroup = Group::factory()->create();
    $introducerUser = User::factory()->create(['default_group_id' => $introducerGroup->id]);

    $otherIntroducerGroup = Group::factory()->create();
    $otherIntroducerUser = User::factory()->create(['default_group_id' => $otherIntroducerGroup->id]);

    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(3)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_by_id' => $introducerUser->id,
        ]);

    // Applications from a different introducer group — should be excluded.
    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(2)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_by_id' => $otherIntroducerUser->id,
        ]);

    $report = app(ActiveDealsReport::class)->__invoke(
        $brokerGroup,
        null,
        collect([$introducerGroup]),
    );

    expect($report)->toEqual([
        ['No Lead Source', 3],
    ]);
});

it('filters active deals by introducer group, grouped by introducer', function () {
    $brokerUser = User::factory()->newcrm()->create();
    $brokerGroup = $brokerUser->defaultGroup;

    $introducerGroupA = Group::factory()->create(['name' => 'Introducer A']);
    $introducerUserA = User::factory()->create(['default_group_id' => $introducerGroupA->id]);

    $introducerGroupB = Group::factory()->create(['name' => 'Introducer B']);
    $introducerUserB = User::factory()->create(['default_group_id' => $introducerGroupB->id]);

    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(4)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_by_id' => $introducerUserA->id,
        ]);

    // Applications from a different introducer group — should be excluded.
    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(2)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_by_id' => $introducerUserB->id,
        ]);

    $report = app(ActiveDealsReport::class)->__invoke(
        $brokerGroup,
        null,
        collect([$introducerGroupA]),
        groupByIntroducer: true,
    );

    expect($report)->toEqual([
        ['Introducer A', 4],
    ]);
});

it('filters active deals by introducer group and broker, grouped by introducer', function () {
    $brokerUser = User::factory()->newcrm()->create();
    $brokerGroup = $brokerUser->defaultGroup;
    $otherBrokerUser = User::factory()->create(['default_group_id' => $brokerGroup->id]);

    $introducerGroupA = Group::factory()->create(['name' => 'Introducer A']);
    $introducerUserA = User::factory()->create(['default_group_id' => $introducerGroupA->id]);

    $introducerGroupB = Group::factory()->create(['name' => 'Introducer B']);
    $introducerUserB = User::factory()->create(['default_group_id' => $introducerGroupB->id]);

    // Matching: brokerUser + introducerGroupA — 4 applications.
    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(4)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_by_id' => $introducerUserA->id,
        ]);

    // Excluded: different broker.
    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(3)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $otherBrokerUser->id,
            'referred_by_id' => $introducerUserA->id,
        ]);

    // Excluded: different introducer group.
    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(2)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_by_id' => $introducerUserB->id,
        ]);

    $report = app(ActiveDealsReport::class)->__invoke(
        $brokerGroup,
        collect([$brokerUser]),
        collect([$introducerGroupA]),
        groupByIntroducer: true,
    );

    expect($report)->toEqual([
        ['Introducer A', 4],
    ]);
});

it('filters active deals by introducer group and broker, not grouped by introducer', function () {
    $brokerUser = User::factory()->newcrm()->create();
    $brokerGroup = $brokerUser->defaultGroup;
    $otherBrokerUser = User::factory()->create(['default_group_id' => $brokerGroup->id]);

    $introducerGroupA = Group::factory()->create(['name' => 'Introducer A']);
    $introducerUserA = User::factory()->create(['default_group_id' => $introducerGroupA->id]);

    $introducerGroupB = Group::factory()->create(['name' => 'Introducer B']);
    $introducerUserB = User::factory()->create(['default_group_id' => $introducerGroupB->id]);

    // Matching: brokerUser + introducerGroupA — 4 applications.
    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(4)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_by_id' => $introducerUserA->id,
        ]);

    // Excluded: different broker.
    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(3)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $otherBrokerUser->id,
            'referred_by_id' => $introducerUserA->id,
        ]);

    // Excluded: different introducer group.
    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(2)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_by_id' => $introducerUserB->id,
        ]);

    $report = app(ActiveDealsReport::class)->__invoke(
        $brokerGroup,
        collect([$brokerUser]),
        collect([$introducerGroupA]),
    );

    expect($report)->toEqual([
        ['No Lead Source', 4],
    ]);
});
