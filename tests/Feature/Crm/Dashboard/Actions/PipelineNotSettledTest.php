<?php

declare(strict_types=1);

use App\Crm\Dashboard\Actions\GetPipelineNotSettled;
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

    $this->action = app(GetPipelineNotSettled::class);
});

it('returns applications with an estimated settlement date within the current month', function () {
    $application = Application::factory()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

    expect($results->pluck('id'))->toContain($application->id);
});

it('includes applications with estimated settlement on the first day of the current month', function () {
    $application = Application::factory()
        ->withLoan(['estimated_settlement' => Date::now()->startOfMonth()])
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

    expect($results->pluck('id'))->toContain($application->id);
});

it('includes applications with estimated settlement on the last day of the current month', function () {
    $application = Application::factory()
        ->withLoan(['estimated_settlement' => Date::now()->endOfMonth()])
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

    expect($results->pluck('id'))->toContain($application->id);
});

it('excludes closed won applications', function () {
    $application = Application::factory()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $application->update(['status' => ApplicationStatus::closedWon()]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

    expect($results->pluck('id'))->not->toContain($application->id);
});

it('excludes closed lost applications', function () {
    $application = Application::factory()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $application->update(['status' => ApplicationStatus::closedLost()]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

    expect($results->pluck('id'))->not->toContain($application->id);
});

it('includes applications with active statuses', function () {
    collect([
        ApplicationStatus::submitted(),
        ApplicationStatus::approved(),
        ApplicationStatus::committed(),
    ])->each(function (ApplicationStatus $status) {
        $application = Application::factory()
            ->withLoan(['estimated_settlement' => Date::now()])
            ->create([
                'group_id' => $this->user->default_group_id,
                'owner_user_id' => $this->user->id,
            ]);

        $application->update(['status' => $status]);

        $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

        expect($results->pluck('id'))->toContain($application->id);
    });
});

it('excludes applications without a loan', function () {
    $application = Application::factory()
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

    expect($results->pluck('id'))->not->toContain($application->id);
});

it('excludes applications with estimated settlement in the previous month', function () {
    $application = Application::factory()
        ->withLoan(['estimated_settlement' => Date::now()->subMonthNoOverflow()->endOfMonth()])
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

    expect($results->pluck('id'))->not->toContain($application->id);
});

it('excludes applications with estimated settlement in the next month', function () {
    $application = Application::factory()
        ->withLoan(['estimated_settlement' => Date::now()->addMonth()->startOfMonth()])
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]));

    expect($results->pluck('id'))->not->toContain($application->id);
});

it('returns last months applications when lastMonth is true', function () {
    $application = Application::factory()
        ->withLoan(['estimated_settlement' => Date::now()->subMonthNoOverflow()->startOfMonth()])
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user]), lastMonth: true);

    expect($results->pluck('id'))->toContain($application->id);
});

it('excludes current month applications when lastMonth is true', function () {
    Application::factory()
        ->withLoan(['estimated_settlement' => Date::now()])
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
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $app2 = Application::factory()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $anotherUser->default_group_id,
            'owner_user_id' => $anotherUser->id,
        ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect([$this->user, $anotherUser]));

    expect($results->pluck('id'))
        ->toContain($app1->id)
        ->toContain($app2->id);
});

it('returns all group applications when no users are specified', function () {
    $anotherUser = User::factory()->create([
        'default_group_id' => $this->user->default_group_id,
    ]);

    $app1 = Application::factory()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $this->user->default_group_id,
            'owner_user_id' => $this->user->id,
        ]);

    $app2 = Application::factory()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $anotherUser->default_group_id,
            'owner_user_id' => $anotherUser->id,
        ]);

    $results = $this->action->__invoke($this->user->defaultGroupOrFail(), collect());

    expect($results->pluck('id'))
        ->toContain($app1->id)
        ->toContain($app2->id);
});
