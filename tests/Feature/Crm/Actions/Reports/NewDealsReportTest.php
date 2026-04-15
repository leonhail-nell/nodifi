<?php

declare(strict_types=1);

use App\Crm\Actions\Reports\NewDealsReport;
use App\Enums\Leads\Source;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('returns new deals grouped by lead source', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    $from = Carbon::parse('2024-01-01');
    $to = Carbon::parse('2024-01-31');

    Application::factory()
        ->consumerIndividual()
        ->afterCreating(fn ($application) => $application->leads()->save(Lead::factory()->create(['source' => Source::PaidGoogle])))
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => Carbon::parse('2024-01-15'),
        ])
        ->createMany(4);

    Application::factory()
        ->consumerIndividual()
        ->afterCreating(fn ($application) => $application->leads()->save(Lead::factory()->create(['source' => Source::PaidFacebook])))
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => Carbon::parse('2024-01-15'),
        ])
        ->createMany(3);

    $report = app(NewDealsReport::class)->__invoke($user->defaultGroup, $from, $to);

    expect($report)->toEqualCanonicalizing([
        ['Paid - Google', 4],
        ['Paid - Facebook', 3],
    ]);
});

it('groups applications with no lead source as "No Lead Source"', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    $from = Carbon::parse('2024-06-01');
    $to = Carbon::parse('2024-06-30');

    Application::factory()
        ->consumerIndividual()
        ->times(2)
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => Carbon::parse('2024-06-15'),
        ]);

    $report = app(NewDealsReport::class)->__invoke($user->defaultGroup, $from, $to);

    expect($report)->toEqualCanonicalizing([
        ['No Lead Source', 2],
    ]);
});

it('excludes applications outside the date range', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    $from = Carbon::parse('2024-03-01');
    $to = Carbon::parse('2024-03-31');

    // Applications within the date range.
    Application::factory()
        ->consumerIndividual()
        ->afterCreating(fn ($application) => $application->leads()->save(Lead::factory()->create(['source' => Source::ReferralWordOfMouth])))
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => Carbon::parse('2024-03-15'),
        ])
        ->createMany(3);

    // Applications before the date range.
    Application::factory()
        ->consumerIndividual()
        ->afterCreating(fn ($application) => $application->leads()->save(Lead::factory()->create(['source' => Source::ReferralWordOfMouth])))
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => Carbon::parse('2024-02-28'),
        ])
        ->createMany(5);

    // Applications after the date range.
    Application::factory()
        ->consumerIndividual()
        ->afterCreating(fn ($application) => $application->leads()->save(Lead::factory()->create(['source' => Source::ReferralWordOfMouth])))
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => Carbon::parse('2024-04-01'),
        ])
        ->createMany(2);

    $report = app(NewDealsReport::class)->__invoke($user->defaultGroup, $from, $to);

    expect($report)->toEqualCanonicalizing([
        ['Referral - Word of Mouth', 3],
    ]);
});

it('filters new deals by broker', function () {
    $user1 = User::factory()
        ->newcrm()
        ->create();

    $user2 = User::factory()
        ->create([
            'default_group_id' => $user1->default_group_id,
        ]);

    $from = Carbon::parse('2024-01-01');
    $to = Carbon::parse('2024-01-31');

    Application::factory()
        ->consumerIndividual()
        ->times(4)
        ->create([
            'group_id' => $user1->defaultGroup->id,
            'owner_user_id' => $user1->id,
            'created_at' => Carbon::parse('2024-01-10'),
        ]);

    Application::factory()
        ->consumerIndividual()
        ->times(3)
        ->create([
            'group_id' => $user2->defaultGroup->id,
            'owner_user_id' => $user2->id,
            'created_at' => Carbon::parse('2024-01-10'),
        ]);

    $report = app(NewDealsReport::class)->__invoke($user1->defaultGroup, $from, $to, collect([$user2]));

    expect($report)->toEqual([
        ['No Lead Source', 3],
    ]);
});

it('excludes applications from other broker groups', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    $otherUser = User::factory()
        ->newcrm()
        ->create();

    $from = Carbon::parse('2024-01-01');
    $to = Carbon::parse('2024-01-31');

    Application::factory()
        ->consumerIndividual()
        ->afterCreating(fn ($application) => $application->leads()->save(Lead::factory()->create(['source' => Source::PaidGoogle])))
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => Carbon::parse('2024-01-15'),
        ])
        ->createMany(2);

    // Applications belonging to a different broker group.
    Application::factory()
        ->consumerIndividual()
        ->afterCreating(fn ($application) => $application->leads()->save(Lead::factory()->create(['source' => Source::PaidGoogle])))
        ->state([
            'group_id' => $otherUser->defaultGroup->id,
            'owner_user_id' => $otherUser->id,
            'created_at' => Carbon::parse('2024-01-15'),
        ])
        ->createMany(5);

    $report = app(NewDealsReport::class)->__invoke($user->defaultGroup, $from, $to);

    expect($report)->toEqualCanonicalizing([
        ['Paid - Google', 2],
    ]);
});

it('filters new deals by broker when used with introducer groups', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    $brokerGroup = $user->defaultGroup;
    $otherUser = User::factory()->create(['default_group_id' => $brokerGroup->id]);

    $introducerGroup = Group::factory()->create(['name' => 'Introducer A']);
    $introducerUser = User::factory()->create(['default_group_id' => $introducerGroup->id]);

    $from = Date::parse('2024-02-01');
    $to = Date::parse('2024-02-28');

    // user's deals via introducer.
    Application::factory()
        ->consumerIndividual()
        ->times(3)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $introducerUser->id,
            'created_at' => Date::parse('2024-02-15'),
        ]);

    // otherUser's deals via same introducer — should be excluded.
    Application::factory()
        ->consumerIndividual()
        ->times(2)
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $otherUser->id,
            'referred_by_id' => $introducerUser->id,
            'created_at' => Date::parse('2024-02-15'),
        ]);

    $report = app(NewDealsReport::class)->__invoke(
        $brokerGroup, $from, $to,
        brokers: collect([$user]),
        introducerGroups: collect([$introducerGroup]),
        groupByIntroducer: true,
    );

    expect($report)->toEqual([
        ['Introducer A', 3],
    ]);
});

it('groups new deals by introducer', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    $introducerGroupA = Group::factory()->create(['name' => 'Introducer A']);
    $introducerUserA = User::factory()->create(['default_group_id' => $introducerGroupA->id]);

    $introducerGroupB = Group::factory()->create(['name' => 'Introducer B']);
    $introducerUserB = User::factory()->create(['default_group_id' => $introducerGroupB->id]);

    $from = Date::parse('2024-01-01');
    $to = Date::parse('2024-01-31');

    Application::factory()
        ->consumerIndividual()
        ->times(4)
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $introducerUserA->id,
            'created_at' => Date::parse('2024-01-15'),
        ]);

    Application::factory()
        ->consumerIndividual()
        ->times(2)
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $introducerUserB->id,
            'created_at' => Date::parse('2024-01-15'),
        ]);

    $report = app(NewDealsReport::class)->__invoke(
        $user->defaultGroup, $from, $to,
        brokers: null,
        introducerGroups: collect([$introducerGroupA, $introducerGroupB]),
        groupByIntroducer: true,
    );

    expect($report)->toEqualCanonicalizing([
        ['Introducer A', 4],
        ['Introducer B', 2],
    ]);
});

it('returns results ordered by application count descending', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    $from = Carbon::parse('2024-01-01');
    $to = Carbon::parse('2024-01-31');

    Application::factory()
        ->consumerIndividual()
        ->afterCreating(fn ($application) => $application->leads()->save(Lead::factory()->create(['source' => Source::PaidFacebook])))
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => Carbon::parse('2024-01-15'),
        ])
        ->createMany(2);

    Application::factory()
        ->consumerIndividual()
        ->afterCreating(fn ($application) => $application->leads()->save(Lead::factory()->create(['source' => Source::PaidGoogle])))
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => Carbon::parse('2024-01-15'),
        ])
        ->createMany(5);

    Application::factory()
        ->consumerIndividual()
        ->times(1)
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'created_at' => Carbon::parse('2024-01-15'),
        ]);

    $report = app(NewDealsReport::class)->__invoke($user->defaultGroup, $from, $to);

    expect($report)
        ->{0}->toBe(['Paid - Google', 5])
        ->{1}->toBe(['Paid - Facebook', 2])
        ->{2}->toBe(['No Lead Source', 1]);
});
