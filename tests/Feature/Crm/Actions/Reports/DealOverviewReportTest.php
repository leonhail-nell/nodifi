<?php

declare(strict_types=1);

use App\Crm\Actions\Reports\DealOverviewReport;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\User;
use Carbon\Carbon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('returns the settled count for closed won applications within the date range', function () {
    $user = User::factory()->newcrm()->create();

    $from = Carbon::parse('2024-01-01');
    $to = Carbon::parse('2024-01-31');

    Application::factory()
        ->times(3)
        ->settled()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2024-01-15',
        ]);

    $report = app(DealOverviewReport::class)->__invoke($user->defaultGroup, $from, $to);

    expect($report)
        ->{0}->toBe(['Settled', 3.0])
        ->{1}->toBe(['Amount Financed', 0.0])
        ->{2}->toBe(['Commission', 0.0]);
});

it('returns the total amount financed from joined loans', function () {
    $user = User::factory()->newcrm()->create();

    $from = Carbon::parse('2024-02-01');
    $to = Carbon::parse('2024-02-28');

    $application1 = Application::factory()
        ->settled()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2024-02-15',
        ]);

    $application2 = Application::factory()
        ->settled()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2024-02-20',
        ]);

    $application1->loan()->createQuietly(['actual_total_amount_financed' => 40000]);
    $application2->loan()->createQuietly(['actual_total_amount_financed' => 60000]);

    $report = app(DealOverviewReport::class)->__invoke($user->defaultGroup, $from, $to);

    expect($report)
        ->{0}->toBe(['Settled', 2.0])
        ->{1}->toBe(['Amount Financed', 100000.0]);
});

it('returns commission exclusive of GST for settled applications', function () {
    $user = User::factory()->newcrm()->create();

    $from = Carbon::parse('2024-03-01');
    $to = Carbon::parse('2024-03-31');

    $application = Application::factory()
        ->settled()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'status' => ApplicationStatus::closedWon(),
            'settlement_date' => '2024-03-15',
        ]);

    $application->loan()->createQuietly([
        'actual_broker_fee' => 550,
        'actual_lender_rebate' => 0,
        'actual_broker_commission_inc_gst' => 550,
    ]);

    $report = app(DealOverviewReport::class)->__invoke($user->defaultGroup, $from, $to);

    expect($report)
        ->{2}->toBe(['Commission', 1000.0]);
});

it('excludes applications outside the date range', function () {
    $user = User::factory()->newcrm()->create();

    $from = Carbon::parse('2024-04-01');
    $to = Carbon::parse('2024-04-30');

    // Before the range.
    Application::factory()
        ->times(2)
        ->settled()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2024-03-31',
        ]);

    // After the range.
    Application::factory()
        ->times(2)
        ->settled()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2024-05-01',
        ]);

    $report = app(DealOverviewReport::class)->__invoke($user->defaultGroup, $from, $to);

    expect($report)
        ->{0}->toBe(['Settled', 0.0]);
});

it('excludes applications from other broker groups', function () {
    $user = User::factory()->newcrm()->create();
    $otherUser = User::factory()->newcrm()->create();

    $from = Carbon::parse('2024-05-01');
    $to = Carbon::parse('2024-05-31');

    Application::factory()
        ->times(3)
        ->settled()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'status' => ApplicationStatus::closedWon(),
            'settlement_date' => '2024-05-15',
        ]);

    // Applications belonging to a different broker group.
    Application::factory()
        ->times(5)
        ->settled()
        ->create([
            'group_id' => $otherUser->defaultGroup->id,
            'owner_user_id' => $otherUser->id,
            'settlement_date' => '2024-05-15',
        ]);

    $report = app(DealOverviewReport::class)->__invoke($user->defaultGroup, $from, $to);

    expect($report)
        ->{0}->toBe(['Settled', 3.0]);
});

it('excludes applications that are not closed won', function () {
    $user = User::factory()->newcrm()->create();

    $from = Carbon::parse('2024-06-01');
    $to = Carbon::parse('2024-06-30');

    Application::factory()
        ->times(3)
        ->submitted()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2024-06-15',
        ]);

    $report = app(DealOverviewReport::class)->__invoke($user->defaultGroup, $from, $to);

    expect($report)
        ->{0}->toBe(['Settled', 0.0]);
});

it('filters settled applications by broker', function () {
    $user1 = User::factory()->newcrm()->create();

    $user2 = User::factory()->create([
        'default_group_id' => $user1->default_group_id,
    ]);

    $from = Carbon::parse('2024-07-01');
    $to = Carbon::parse('2024-07-31');

    Application::factory()
        ->times(4)
        ->settled()
        ->create([
            'group_id' => $user1->defaultGroup->id,
            'owner_user_id' => $user1->id,
            'settlement_date' => '2024-07-10',
        ]);

    Application::factory()
        ->times(2)
        ->settled()
        ->create([
            'group_id' => $user1->defaultGroup->id,
            'owner_user_id' => $user2->id,
            'status' => ApplicationStatus::closedWon(),
            'settlement_date' => '2024-07-10',
        ]);

    $report = app(DealOverviewReport::class)->__invoke($user1->defaultGroup, $from, $to, collect([$user2]));

    expect($report)
        ->{0}->toBe(['Settled', 2.0]);
});

it('filters settled applications by broker when used with introducer groups', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    $brokerGroup = $user->defaultGroup;
    $otherUser = User::factory()->create(['default_group_id' => $brokerGroup->id]);

    $introducerGroup = Group::factory()->create();
    $introducerUser = User::factory()->create(['default_group_id' => $introducerGroup->id]);

    $from = Carbon::parse('2024-09-01');
    $to = Carbon::parse('2024-09-30');

    // user's settled deal via introducer.
    Application::factory()
        ->times(2)
        ->settled()
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $introducerUser->id,
            'settlement_date' => '2024-09-15',
        ]);

    // otherUser's settled deal via same introducer — should be excluded.
    Application::factory()
        ->times(3)
        ->settled()
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $otherUser->id,
            'referred_by_id' => $introducerUser->id,
            'settlement_date' => '2024-09-15',
        ]);

    $report = app(DealOverviewReport::class)->__invoke(
        $brokerGroup, $from, $to,
        brokers: collect([$user]),
        introducerGroups: collect([$introducerGroup]),
    );

    expect($report)
        ->{0}->toBe(['Settled', 2.0]);
});

it('filters settled applications by introducer group', function () {
    $user = User::factory()->newcrm()->create();

    $introducerGroup = Group::factory()->create();
    $introducerUser = User::factory()->create(['default_group_id' => $introducerGroup->id]);

    $otherIntroducerGroup = Group::factory()->create();
    $otherIntroducerUser = User::factory()->create(['default_group_id' => $otherIntroducerGroup->id]);

    $from = Date::parse('2024-08-01');
    $to = Date::parse('2024-08-31');

    // Applications from the target introducer group.
    Application::factory()
        ->times(3)
        ->settled()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $introducerUser->id,
            'settlement_date' => '2024-08-15',
        ]);

    // Applications from a different introducer group — should be excluded.
    Application::factory()
        ->times(5)
        ->settled()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $otherIntroducerUser->id,
            'settlement_date' => '2024-08-15',
        ]);

    $report = app(DealOverviewReport::class)->__invoke(
        $user->defaultGroup, $from, $to,
        brokers: null,
        introducerGroups: collect([$introducerGroup]),
    );

    expect($report)
        ->{0}->toBe(['Settled', 3.0]);
});
