<?php

declare(strict_types=1);

use App\Crm\Dashboard\Actions\GetPipelineSettlementsAggregate;
use App\Crm\Dashboard\Data\PipelineAggregateResult;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\User;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->user = User::factory()
        ->newcrm()
        ->create();

    $this->user->defaultGroup()->associate($this->brokerGroup)->save();

    $this->action = app(GetPipelineSettlementsAggregate::class);
});

it('returns an aggregate result for each broker with settled applications this month', function () {
    Application::factory()
        ->won()
        ->withLoan()
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->user->id,
        ]);

    $results = $this->action->__invoke(
        inBrokerGroup: $this->brokerGroup,
        forUsers: collect([$this->user]),
    );

    expect($results)->toHaveCount(1)
        ->and($results->first())->toBeInstanceOf(PipelineAggregateResult::class)
        ->and($results->first()->brokerId)->toBe((string) $this->user->id)
        ->and($results->first()->brokerName)->toBe($this->user->name)
        ->and($results->first()->records)->toBe(1);
});

it('counts multiple applications per broker in a single aggregate row', function () {
    Application::factory()
        ->won()
        ->withLoan()
        ->count(3)
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->user->id,
        ]);

    $results = $this->action->__invoke(
        inBrokerGroup: $this->brokerGroup,
        forUsers: collect([$this->user]),
    );

    expect($results)->toHaveCount(1)
        ->and($results->first()->records)->toBe(3);
});

it('returns a separate aggregate row for each broker in the group', function () {
    $anotherUser = User::factory()->newcrm()->create();
    $anotherUser->defaultGroup()->associate($this->brokerGroup)->save();

    Application::factory()->won()->withLoan()->create([
        'group_id' => $this->brokerGroup->id,
        'owner_user_id' => $this->user->id,
    ]);

    Application::factory()->won()->withLoan()->create([
        'group_id' => $this->brokerGroup->id,
        'owner_user_id' => $anotherUser->id,
    ]);

    $results = $this->action->__invoke(
        inBrokerGroup: $this->brokerGroup,
        forUsers: collect(),
    );

    expect($results)->toHaveCount(2)
        ->and($results->pluck('brokerId'))
        ->toContain((string) $this->user->id)
        ->toContain((string) $anotherUser->id);
});

it('filters results to the specified users when forUsers is not empty', function () {
    $anotherUser = User::factory()->newcrm()->create();
    $anotherUser->defaultGroup()->associate($this->brokerGroup)->save();

    Application::factory()->won()->withLoan()->create([
        'group_id' => $this->brokerGroup->id,
        'owner_user_id' => $this->user->id,
    ]);

    Application::factory()->won()->withLoan()->create([
        'group_id' => $this->brokerGroup->id,
        'owner_user_id' => $anotherUser->id,
    ]);

    $results = $this->action->__invoke(
        inBrokerGroup: $this->brokerGroup,
        forUsers: collect([$this->user]),
    );

    expect($results)->toHaveCount(1)
        ->and($results->first()->brokerId)->toBe((string) $this->user->id);
});

it('returns all brokers in the group when forUsers is empty', function () {
    $anotherUser = User::factory()->newcrm()->create();
    $anotherUser->defaultGroup()->associate($this->brokerGroup)->save();

    Application::factory()->won()->withLoan()->create([
        'group_id' => $this->brokerGroup->id,
        'owner_user_id' => $this->user->id,
    ]);

    Application::factory()->won()->withLoan()->create([
        'group_id' => $this->brokerGroup->id,
        'owner_user_id' => $anotherUser->id,
    ]);

    $results = $this->action->__invoke(
        inBrokerGroup: $this->brokerGroup,
        forUsers: collect(),
    );

    expect($results)->toHaveCount(2)
        ->and($results->pluck('brokerId'))
        ->toContain((string) $this->user->id)
        ->toContain((string) $anotherUser->id);
});

it('excludes applications that are not closed won', function () {
    collect([
        ApplicationStatus::submitted(),
        ApplicationStatus::approved(),
        ApplicationStatus::committed(),
        ApplicationStatus::closedLost(),
    ])->each(function (ApplicationStatus $status) {
        $application = Application::factory()->withLoan()->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->user->id,
        ]);

        $application->update([
            'status' => $status,
            'settlement_date' => Date::now(),
        ]);
    });

    $results = $this->action->__invoke(
        inBrokerGroup: $this->brokerGroup,
        forUsers: collect([$this->user]),
    );

    expect($results)->toBeEmpty();
});

it('returns last month settlements', function () {
    $application = Application::factory()->won()->withLoan()->create([
        'group_id' => $this->brokerGroup->id,
        'owner_user_id' => $this->user->id,
    ]);

    $application->update(['settlement_date' => Date::now()->subMonth()->startOfMonth()]);

    $results = $this->action->__invoke(
        inBrokerGroup: $this->brokerGroup,
        forUsers: collect([$this->user]),
        lastMonth: true,
    );

    expect($results)->toHaveCount(1)
        ->and($results->first()->brokerId)->toBe((string) $this->user->id);
});
