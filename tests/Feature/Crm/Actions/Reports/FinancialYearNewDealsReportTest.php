<?php

declare(strict_types=1);

use App\Crm\Actions\Reports\FinancialYearNewDealsReport;
use App\Enums\Leads\Source;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\User;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('returns data in the correct format', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()
        ->newcrm()
        ->create();

    Application::factory()
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ])
        ->createMany(4);

    Application::factory()
        ->times(4)
        ->afterCreating(fn ($application) => $application
            ->leads()
            ->save(Lead::factory()->create([
                'application_id' => $application->id,
                'source' => Source::PaidFacebook,
            ])))
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => Date::now()->subMonth(),
        ])
        ->create();

    Application::factory()
        ->times(2)
        ->afterCreating(fn ($application) => $application
            ->leads()
            ->save(Lead::factory()->create([
                'application_id' => $application->id,
                'source' => Source::PaidFacebook,
            ])))
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => Date::now()->subMonths(2),
        ])
        ->create();

    Application::factory()
        ->times(2)
        ->afterCreating(fn ($application) => $application
            ->leads()
            ->save(Lead::factory()->create([
                'application_id' => $application->id,
                'source' => Source::PaidGoogle,
            ])))
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => Date::now()->subMonth(),
        ])
        ->create();

    // Next financial year.
    Application::factory()
        ->times(1)
        ->afterCreating(fn ($application) => $application
            ->leads()
            ->save(Lead::factory()->create([
                'application_id' => $application->id,
                'source' => Source::PaidFacebook,
            ])))
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => '2026-07-01 00:00:00',
        ])
        ->create();

    // Last financial year.
    Application::factory()
        ->times(1)
        ->afterCreating(fn ($application) => $application
            ->leads()
            ->save(Lead::factory()->create([
                'application_id' => $application->id,
                'source' => Source::PaidFacebook,
            ])))
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => '2025-06-30 23:59:59',
        ])
        ->create();

    $result = app(FinancialYearNewDealsReport::class)->__invoke(
        brokerGroup: $user->defaultGroup,
    );

    expect($result)->toEqual([
        ['Jul', []],
        ['Aug', []],
        ['Sep', []],
        ['Oct', []],
        ['Nov', []],
        ['Dec', []],
        ['Jan', [
            ['Paid - Facebook', 2],
        ]],
        ['Feb', [
            ['Paid - Facebook', 4],
            ['Paid - Google', 2],
        ]],
        ['Mar', [
            ['No Lead Source', 4],
        ]],
        ['Apr', []],
        ['May', []],
        ['Jun', [
            ['Last Financial Year', 1],
        ]],
    ]);
});

it('excludes applications belonging to another group', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()->newcrm()->create();
    $otherUser = User::factory()->newcrm()->create();

    Application::factory()
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ])
        ->createMany(3);

    Application::factory()
        ->state([
            'group_id' => $otherUser->defaultGroup->id,
            'owner_user_id' => $otherUser->id,
        ])
        ->createMany(2);

    $result = app(FinancialYearNewDealsReport::class)->__invoke(
        brokerGroup: $user->defaultGroup,
    );

    expect($result)->toEqual([
        ['Jul', []],
        ['Aug', []],
        ['Sep', []],
        ['Oct', []],
        ['Nov', []],
        ['Dec', []],
        ['Jan', []],
        ['Feb', []],
        ['Mar', [
            ['No Lead Source', 3],
        ]],
        ['Apr', []],
        ['May', []],
        ['Jun', []],
    ]);
});

it('filters results to the specified brokers', function () {
    Date::setTestNow('2026-03-11');

    $user1 = User::factory()->newcrm()->create();
    $user2 = User::factory()->create();
    $user2->defaultGroup()->associate($user1->defaultGroup)->save();
    $user2->groups()->attach($user1->defaultGroup);

    Application::factory()
        ->state([
            'group_id' => $user1->defaultGroup->id,
            'owner_user_id' => $user1->id,
        ])
        ->createMany(3);

    Application::factory()
        ->state([
            'group_id' => $user1->defaultGroup->id,
            'owner_user_id' => $user2->id,
        ])
        ->createMany(2);

    $result = app(FinancialYearNewDealsReport::class)->__invoke(
        brokerGroup: $user1->defaultGroup,
        brokers: collect([$user1]),
    );

    expect($result)->toEqual([
        ['Jul', []],
        ['Aug', []],
        ['Sep', []],
        ['Oct', []],
        ['Nov', []],
        ['Dec', []],
        ['Jan', []],
        ['Feb', []],
        ['Mar', [
            ['No Lead Source', 3],
        ]],
        ['Apr', []],
        ['May', []],
        ['Jun', []],
    ]);
});

it('includes applications created on the financial year start boundary', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()->newcrm()->create();

    Application::factory()
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => '2025-07-01 00:00:00',
        ])
        ->create();

    $result = app(FinancialYearNewDealsReport::class)->__invoke(
        brokerGroup: $user->defaultGroup,
    );

    expect($result)->toEqual([
        ['Jul', [
            ['No Lead Source', 1],
        ]],
        ['Aug', []],
        ['Sep', []],
        ['Oct', []],
        ['Nov', []],
        ['Dec', []],
        ['Jan', []],
        ['Feb', []],
        ['Mar', []],
        ['Apr', []],
        ['May', []],
        ['Jun', []],
    ]);
});

it('includes applications created on the financial year end boundary', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()->newcrm()->create();

    Application::factory()
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => '2026-06-30 23:59:59',
        ])
        ->create();

    $result = app(FinancialYearNewDealsReport::class)->__invoke(
        brokerGroup: $user->defaultGroup,
    );

    expect($result)->toEqual([
        ['Jul', []],
        ['Aug', []],
        ['Sep', []],
        ['Oct', []],
        ['Nov', []],
        ['Dec', []],
        ['Jan', []],
        ['Feb', []],
        ['Mar', []],
        ['Apr', []],
        ['May', []],
        ['Jun', [
            ['No Lead Source', 1],
        ]],
    ]);
});

it('includes last financial year applications created on the start boundary', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()->newcrm()->create();

    Application::factory()
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => '2024-07-01 00:00:00',
        ])
        ->create();

    $result = app(FinancialYearNewDealsReport::class)->__invoke(
        brokerGroup: $user->defaultGroup,
    );

    expect($result)->toEqual([
        ['Jul', [
            ['Last Financial Year', 1],
        ]],
        ['Aug', []],
        ['Sep', []],
        ['Oct', []],
        ['Nov', []],
        ['Dec', []],
        ['Jan', []],
        ['Feb', []],
        ['Mar', []],
        ['Apr', []],
        ['May', []],
        ['Jun', []],
    ]);
});

it('excludes applications created before the last financial year', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()->newcrm()->create();

    Application::factory()
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => '2024-06-30 23:59:59',
        ])
        ->create();

    $result = app(FinancialYearNewDealsReport::class)->__invoke(
        brokerGroup: $user->defaultGroup,
    );

    expect($result)->toEqual([
        ['Jul', []],
        ['Aug', []],
        ['Sep', []],
        ['Oct', []],
        ['Nov', []],
        ['Dec', []],
        ['Jan', []],
        ['Feb', []],
        ['Mar', []],
        ['Apr', []],
        ['May', []],
        ['Jun', []],
    ]);
});

it('returns all months as empty arrays when no applications exist', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()->newcrm()->create();

    $result = app(FinancialYearNewDealsReport::class)->__invoke(
        brokerGroup: $user->defaultGroup,
    );

    expect($result)->toEqual([
        ['Jul', []],
        ['Aug', []],
        ['Sep', []],
        ['Oct', []],
        ['Nov', []],
        ['Dec', []],
        ['Jan', []],
        ['Feb', []],
        ['Mar', []],
        ['Apr', []],
        ['May', []],
        ['Jun', []],
    ]);
});

it('filters results by broker when used with introducer groups', function () {
    Date::setTestNow('2026-03-11');

    $brokerUser = User::factory()
        ->newcrm()
        ->create();

    $brokerGroup = $brokerUser->defaultGroup;
    $otherBrokerUser = User::factory()->create(['default_group_id' => $brokerGroup->id]);

    $introducerGroup = Group::factory()
        ->introducer()
        ->create(['name' => 'Finance Co']);

    $introducerUser = User::factory()
        ->active()
        ->create(['default_group_id' => $introducerGroup->id]);

    // brokerUser's deals via introducer.
    Application::factory()
        ->times(3)
        ->state([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_by_id' => $introducerUser->id,
        ])
        ->create();

    // otherBrokerUser's deals via same introducer — should be excluded.
    Application::factory()
        ->times(2)
        ->state([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $otherBrokerUser->id,
            'referred_by_id' => $introducerUser->id,
        ])
        ->create();

    $result = app(FinancialYearNewDealsReport::class)->__invoke(
        brokerGroup: $brokerGroup,
        brokers: collect([$brokerUser]),
        introducerGroups: collect([$introducerGroup]),
        groupByIntroducer: true,
    );

    expect($result[8])->toBe(['Mar', [
        ['Finance Co', 3],
    ]]);
});

it('groups results by introducer name', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()->newcrm()->create();

    $introducerGroupA = Group::factory()
        ->introducer()
        ->create(['name' => 'Finance Co']);

    $introducerUserA = User::factory()
        ->active()
        ->create(['default_group_id' => $introducerGroupA->id]);

    $introducerGroupB = Group::factory()
        ->introducer()
        ->create(['name' => 'Loans Inc']);

    $introducerUserB = User::factory()
        ->active()
        ->create(['default_group_id' => $introducerGroupB->id]);

    Application::factory()
        ->times(3)
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $introducerUserA->id,
        ])
        ->create();

    Application::factory()
        ->times(2)
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $introducerUserB->id,
        ])
        ->create();

    $result = app(FinancialYearNewDealsReport::class)->__invoke(
        brokerGroup: $user->defaultGroup,
        introducerGroups: collect([$introducerGroupA, $introducerGroupB]),
        groupByIntroducer: true,
    );

    expect($result)->toEqual([
        ['Jul', []],
        ['Aug', []],
        ['Sep', []],
        ['Oct', []],
        ['Nov', []],
        ['Dec', []],
        ['Jan', []],
        ['Feb', []],
        ['Mar', [
            ['Finance Co', 3],
            ['Loans Inc', 2],
        ]],
        ['Apr', []],
        ['May', []],
        ['Jun', []],
    ]);
});

it('returns no results when an empty introducer groups collection is passed', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()->newcrm()->create();

    $introducerGroup = Group::factory()
        ->introducer()
        ->create(['name' => 'Finance Co']);

    $introducerUser = User::factory()
        ->active()
        ->create(['default_group_id' => $introducerGroup->id]);

    Application::factory()
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $introducerUser->id,
        ])
        ->createMany(3);

    $result = app(FinancialYearNewDealsReport::class)->__invoke(
        brokerGroup: $user->defaultGroup,
        introducerGroups: collect([]),
    );

    expect($result)->toEqual([
        ['Jul', []],
        ['Aug', []],
        ['Sep', []],
        ['Oct', []],
        ['Nov', []],
        ['Dec', []],
        ['Jan', []],
        ['Feb', []],
        ['Mar', []],
        ['Apr', []],
        ['May', []],
        ['Jun', []],
    ]);
});
