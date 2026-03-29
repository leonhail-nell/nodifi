<?php

declare(strict_types=1);

use App\Crm\Dashboard\Actions\GetPipelineSettlements;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\User;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->user = User::factory()
        ->newcrm()
        ->create();

    $this->action = app(GetPipelineSettlements::class);
});

it('returns settled applications with a settlement date within the current month', function () {
    $application = Application::factory()
        ->won()
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

    expect($results->pluck('id'))->toContain($application->id);
});

it('includes applications settled on the first day of the current month', function () {
    $application = Application::factory()
        ->won()
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $application->update([
        'settlement_date' => Date::now()->startOfMonth(),
    ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

    expect($results->pluck('id'))->toContain($application->id);
});

it('includes applications settled on the last day of the current month', function () {
    $application = Application::factory()
        ->won()
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $application->update([
        'settlement_date' => Date::now()->endOfMonth(),
    ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

    expect($results->pluck('id'))->toContain($application->id);
});

it('excludes applications from other groups', function () {
    $otherUser = User::factory()
        ->newcrm()
        ->create();

    $application = Application::factory()
        ->won()
        ->create([
            'group_id' => $otherUser->default_group_id,
            'owner_user_id' => $otherUser->id,
        ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

    expect($results->pluck('id'))->not->toContain($application->id);
});

it('excludes applications that are not closed won', function () {
    collect([
        ApplicationStatus::submitted(),
        ApplicationStatus::approved(),
        ApplicationStatus::committed(),
        ApplicationStatus::closedLost(),
    ])->each(function (ApplicationStatus $status) {
        $application = Application::factory()
            ->create([
                'group_id' => $this->user->default_group_id,
                'owner_user_id' => $this->user->id,
            ]);

        $application->update([
            'status' => $status,
            'settlement_date' => Date::now(),
        ]);
    });

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

    expect($results)->toBeEmpty();
});

it('excludes applications settled in the previous month', function () {
    $application = Application::factory()
        ->won()
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $application->update(['settlement_date' => Date::now()->subMonthNoOverflow()->endOfMonth()]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

    expect($results->pluck('id'))->not->toContain($application->id);
});

it('excludes applications settled in the next month', function () {
    $application = Application::factory()
        ->won()
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $application->update([
        'settlement_date' => Date::now()->addMonth()->startOfMonth(),
    ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

    expect($results->pluck('id'))->not->toContain($application->id);
});

it('returns multiple settled applications within the current month', function () {
    $app1 = Application::factory()
        ->won()
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $app1->update([
        'settlement_date' => Date::now()->startOfMonth(),
    ]);

    $app2 = Application::factory()
        ->won()
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $app2->update([
        'settlement_date' => Date::now()->endOfMonth(),
    ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

    expect($results->pluck('id'))
        ->toContain($app1->id)
        ->toContain($app2->id);
});

it('returns last months applications when lastMonth is true', function () {
    $application = Application::factory()
        ->won()
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $application->update([
        'settlement_date' => Date::now()->subMonthNoOverflow()->startOfMonth(),
    ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]), lastMonth: true);

    expect($results->pluck('id'))->toContain($application->id);
});

it('excludes current month applications when lastMonth is true', function () {
    Application::factory()
        ->won()
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]), lastMonth: true);

    expect($results)->toBeEmpty();
});

it('returns applications for multiple users from the same group', function () {
    $anotherUser = User::factory()->create([
        'default_group_id' => $this->user->default_group_id,
    ]);

    $app1 = Application::factory()
        ->won()
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $app2 = Application::factory()
        ->won()
        ->create([
            'group_id' => $anotherUser->default_group_id,
            'owner_user_id' => $anotherUser->id,
        ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user, $anotherUser]));

    expect($results->pluck('id'))
        ->toContain($app1->id)
        ->toContain($app2->id);
});

it('excludes applications owned by users not in the collection', function () {
    $anotherUser = User::factory()->create([
        'default_group_id' => $this->user->default_group_id,
    ]);

    $application = Application::factory()
        ->won()
        ->create([
            'group_id' => $anotherUser->default_group_id,
            'owner_user_id' => $anotherUser->id,
        ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

    expect($results->pluck('id'))->not->toContain($application->id);
});

it('returns all group applications when no users are specified', function () {
    $anotherUser = User::factory()->create([
        'default_group_id' => $this->user->default_group_id,
    ]);

    $app1 = Application::factory()
        ->won()
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $app2 = Application::factory()
        ->won()
        ->create([
            'group_id' => $anotherUser->default_group_id,
            'owner_user_id' => $anotherUser->id,
        ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect());

    expect($results->pluck('id'))
        ->toContain($app1->id)
        ->toContain($app2->id);
});
