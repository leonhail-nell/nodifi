<?php

declare(strict_types=1);

use App\Crm\Dashboard\Actions\GetPipelineNotSettledAggregate;
use App\Crm\Dashboard\Data\PipelineAggregateResult;
use App\Models\Application\Application;
use App\Models\Application\Group;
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

    $this->action = app(GetPipelineNotSettledAggregate::class);
});

it('returns an aggregate result for each broker with not-settled applications this month', function () {
    Application::factory()
        ->committed()
        ->withLoan(['estimated_settlement' => Date::now()])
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

it('excludes applications with closed won or closed lost status', function () {
    Application::factory()
        ->won()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->user->id,
        ]);

    Application::factory()
        ->lost()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->user->id,
        ]);

    $results = $this->action->__invoke(
        inBrokerGroup: $this->brokerGroup,
        forUsers: collect([$this->user]),
    );

    expect($results)->toBeEmpty();
});

it('excludes applications whose estimated settlement falls outside the current month', function () {
    Application::factory()
        ->committed()
        ->withLoan(['estimated_settlement' => Date::now()->subMonthNoOverflow()])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->user->id,
        ]);

    $results = $this->action->__invoke(
        inBrokerGroup: $this->brokerGroup,
        forUsers: collect([$this->user]),
    );

    expect($results)->toBeEmpty();
});

it('returns last month not-settled applications when lastMonth is true', function () {
    Application::factory()
        ->committed()
        ->withLoan(['estimated_settlement' => Date::now()->subMonthNoOverflow()->startOfMonth()])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->user->id,
        ]);

    $results = $this->action->__invoke(
        inBrokerGroup: $this->brokerGroup,
        forUsers: collect([$this->user]),
        lastMonth: true,
    );

    expect($results)->toHaveCount(1)
        ->and($results->first()->brokerId)->toBe((string) $this->user->id);
});

it('filters results to the specified users when forUsers is not empty', function () {
    $anotherUser = User::factory()->newcrm()->create();
    $anotherUser->defaultGroup()->associate($this->brokerGroup)->save();

    Application::factory()
        ->committed()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->user->id,
        ]);

    Application::factory()
        ->committed()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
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

    Application::factory()
        ->committed()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->user->id,
        ]);

    Application::factory()
        ->committed()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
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
