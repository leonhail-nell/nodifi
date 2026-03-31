<?php

declare(strict_types=1);

use App\Crm\Actions\Reports\FinancialYearAmountFinancedReport;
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

    // 3 settled applications in January with no lead source.
    Application::factory()
        ->times(3)
        ->settled()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2026-01-15',
        ]);

    // 4 settled applications in February with Paid - Facebook lead source.
    Application::factory()
        ->times(4)
        ->settled()
        ->afterCreating(fn ($application) => $application
            ->leads()
            ->save(Lead::factory()->create([
                'application_id' => $application->id,
                'source' => Source::PaidFacebook,
            ])))
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2026-02-20',
        ]);

    // 2 settled applications in February with Paid - Google lead source.
    Application::factory()
        ->times(2)
        ->settled()
        ->afterCreating(fn ($application) => $application
            ->leads()
            ->save(Lead::factory()->create([
                'application_id' => $application->id,
                'source' => Source::PaidGoogle,
            ])))
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2026-02-20',
        ]);

    // 1 settled applications in February last financial year.
    Application::factory()
        ->times(2)
        ->settled()
        ->afterCreating(fn ($application) => $application
            ->leads()
            ->save(Lead::factory()->create([
                'application_id' => $application->id,
                'source' => Source::PaidGoogle,
            ])))
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2025-02-20',
        ]);

    $result = app(FinancialYearAmountFinancedReport::class)->__invoke(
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
            ['No Lead Source', 0],
        ]],
        ['Feb', [
            ['Paid - Facebook', 0],
            ['Paid - Google', 0],
            ['Last Financial Year', 0],
        ]],
        ['Mar', []],
        ['Apr', []],
        ['May', []],
        ['Jun', []],
    ]);
});

it('sums the amount financed per lead source per month', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()->newcrm()->create();

    $application = Application::factory()
        ->settled()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2026-02-20',
        ]);
    $application->loan()->createQuietly(['actual_total_amount_financed' => 40000]);

    $application2 = Application::factory()
        ->settled()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2026-02-20',
        ]);
    $application2->loan()->createQuietly(['actual_total_amount_financed' => 40000]);

    $result = app(FinancialYearAmountFinancedReport::class)->__invoke(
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
        ['Feb', [
            ['No Lead Source', 80000.0],
        ]],
        ['Mar', []],
        ['Apr', []],
        ['May', []],
        ['Jun', []],
    ]);
});

it('excludes applications that are not settled', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()->newcrm()->create();

    // Unsettled application — should not appear in results.
    Application::factory()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2026-03-01',
        ]);

    $result = app(FinancialYearAmountFinancedReport::class)->__invoke(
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

it('excludes applications belonging to another group', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()->newcrm()->create();
    $otherUser = User::factory()->newcrm()->create();

    Application::factory()
        ->times(3)
        ->settled()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2026-03-15',
        ]);

    Application::factory()
        ->times(2)
        ->settled()
        ->create([
            'group_id' => $otherUser->defaultGroup->id,
            'owner_user_id' => $otherUser->id,
            'settlement_date' => '2026-04-15',
        ]);

    $result = app(FinancialYearAmountFinancedReport::class)->__invoke(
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
            ['No Lead Source', 0],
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
        ->times(3)
        ->settled()
        ->create([
            'group_id' => $user1->defaultGroup->id,
            'owner_user_id' => $user1->id,
            'settlement_date' => '2026-03-15',
        ]);

    Application::factory()
        ->times(2)
        ->settled()
        ->create([
            'group_id' => $user1->defaultGroup->id,
            'owner_user_id' => $user2->id,
            'settlement_date' => '2026-04-15',
        ]);

    $result = app(FinancialYearAmountFinancedReport::class)->__invoke(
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
            ['No Lead Source', 0],
        ]],
        ['Apr', []],
        ['May', []],
        ['Jun', []],
    ]);
});

it('includes applications settled on the financial year start boundary', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()->newcrm()->create();

    Application::factory()
        ->settled()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2025-07-01',
        ]);

    $result = app(FinancialYearAmountFinancedReport::class)->__invoke(
        brokerGroup: $user->defaultGroup,
    );

    expect($result)->toEqual([
        ['Jul', [
            ['No Lead Source', 0],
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

it('includes applications settled on the financial year end boundary', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()->newcrm()->create();

    Application::factory()
        ->settled()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2026-06-30',
        ]);

    $result = app(FinancialYearAmountFinancedReport::class)->__invoke(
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
            ['No Lead Source', 0],
        ]],
    ]);
});

it('excludes applications settled after the financial year end boundary', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()->newcrm()->create();

    Application::factory()
        ->settled()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2026-07-01',
        ]);

    $result = app(FinancialYearAmountFinancedReport::class)->__invoke(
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

it('excludes applications settled before the financial year start boundary', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()->newcrm()->create();

    Application::factory()
        ->settled()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2025-06-30',
        ]);

    $result = app(FinancialYearAmountFinancedReport::class)->__invoke(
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
            ['Last Financial Year', 0],
        ]],
    ]);
});

it('groups amounts by lead source within each month', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()->newcrm()->create();

    Application::factory()
        ->times(2)
        ->settled()
        ->afterCreating(function ($application) {
            $application
                ->leads()
                ->save(Lead::factory()->create([
                    'application_id' => $application->id,
                    'source' => Source::PaidFacebook,
                ]));

            $application
                ->loan()
                ->createQuietly(['actual_total_amount_financed' => 40000]);
        })
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2025-09-10',
        ]);

    Application::factory()
        ->times(3)
        ->settled()
        ->afterCreating(function ($application) {
            $application
                ->leads()
                ->save(Lead::factory()->create([
                    'application_id' => $application->id,
                    'source' => Source::PaidGoogle,
                ]));

            $application
                ->loan()
                ->createQuietly(['actual_total_amount_financed' => 40000]);
        })
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2025-09-25',
        ]);

    Application::factory()
        ->times(1)
        ->settled()
        ->afterCreating(function ($application) {
            $application
                ->loan()
                ->createQuietly(['actual_total_amount_financed' => 40000]);
        })
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'settlement_date' => '2025-09-15',
        ]);

    $result = app(FinancialYearAmountFinancedReport::class)->__invoke(
        brokerGroup: $user->defaultGroup,
    );

    expect($result)->toEqual([
        ['Jul', []],
        ['Aug', []],
        ['Sep', [
            ['Paid - Facebook', 80000],
            ['Paid - Google', 120000],
            ['No Lead Source', 40000],
        ]],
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

    $result = app(FinancialYearAmountFinancedReport::class)->__invoke(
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

it('groups results by introducer name', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()
        ->newcrm()
        ->create();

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
        ->times(2)
        ->settled()
        ->afterCreating(fn ($application) => $application
            ->loan()
            ->createQuietly(['actual_total_amount_financed' => 50000]))
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $introducerUserA->id,
            'settlement_date' => '2026-03-15',
        ]);

    Application::factory()
        ->times(3)
        ->settled()
        ->afterCreating(fn ($application) => $application
            ->loan()
            ->createQuietly(['actual_total_amount_financed' => 30000]))
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $introducerUserB->id,
            'settlement_date' => '2026-03-15',
        ]);

    $result = app(FinancialYearAmountFinancedReport::class)->__invoke(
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
            ['Finance Co', 100000.0],
            ['Loans Inc', 90000.0],
        ]],
        ['Apr', []],
        ['May', []],
        ['Jun', []],
    ]);
});

it('returns no results when an empty introducer groups collection is passed', function () {
    Date::setTestNow('2026-03-11');

    $user = User::factory()
        ->newcrm()
        ->create();

    $introducerGroup = Group::factory()
        ->introducer()
        ->create(['name' => 'Finance Co']);

    $introducerUser = User::factory()
        ->active()
        ->create(['default_group_id' => $introducerGroup->id]);

    Application::factory()
        ->times(2)
        ->settled()
        ->afterCreating(fn ($application) => $application
            ->loan()
            ->createQuietly(['actual_total_amount_financed' => 50000]))
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
            'referred_by_id' => $introducerUser->id,
            'settlement_date' => '2026-03-15',
        ]);

    $result = app(FinancialYearAmountFinancedReport::class)->__invoke(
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
