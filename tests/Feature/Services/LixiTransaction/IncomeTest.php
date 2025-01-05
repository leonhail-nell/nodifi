<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\User;
use Illuminate\Support\Facades\Bus;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services', 'Lixi');

beforeEach(function () {
    Bus::fake([
        CreateFoldersForApplication::class,
    ]);
});

it('handles applicant income', function (string $package, string $kind, string $resource, int $count) {
    /** @var \App\User $actor */
    $actor = tap($this->resolveActor('admin'), function (User $actor) {
        Passport::actingAs($actor);

        $actor->load('groups');
    });

    User::factory()->active()->create([
        'email' => 'chris.sims@nodifi.test',
    ])->groups()->attach($actor->groups->first());

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $this->fixture("lixi/package/{$package}"),
            'groups' => [
                'id' => $actor->groups->first()->getKey(),
            ],
            'users' => [
                'id' => $actor->getKey(),
            ],
        ])
        ->assertCreated();

    $application = Application::query()
        ->with('incomes', "{$resource}.incomes")
        ->firstWhere('guid', $response->json('application.guid'));

    // Ensure the income is attached to the application
    expect($application->incomes->where('kind_id', $kind)->count())->toBe($count);

    // Ensure the income is attached to the resource
    expect($application->{$resource}->filter(function ($resource) use ($kind) {
        return $resource->incomes->contains('kind_id', $kind);
    })->count())->toBe($count);
})->with('applicationIncomeProvider');

it('handles real estate income', function () {
    /** @var \App\User $actor */
    $actor = tap($this->resolveActor('admin'), function (User $actor) {
        Passport::actingAs($actor);

        $actor->load('groups');
    });

    User::factory()->active()->create([
        'email' => 'chris.sims@nodifi.test',
    ])->groups()->attach($actor->groups->first());

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
            'groups' => [
                'id' => $actor->groups->first()->getKey(),
            ],
            'users' => [
                'id' => $actor->getKey(),
            ],
        ])
        ->assertCreated();

    $application = Application::with('people.incomes')->firstWhere('guid', $response->json('application.guid'));

    // Ensure the income is attached to the person
    expect($application->people->filter(function ($person) {
        return $person->incomes->contains('kind_id', '12-21');
    })->count())->toBe(1);
});

it('handles payg employer details', function () {
    /** @var \App\User $actor */
    $actor = tap($this->resolveActor('admin'), function (User $actor) {
        Passport::actingAs($actor);

        $actor->load('groups');
    });

    User::factory()->active()->create([
        'email' => 'chris.sims@nodifi.test',
    ])->groups()->attach($actor->groups->first());

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $this->fixture('lixi/package/mycrm-2521440'),
            'groups' => [
                'id' => $actor->groups->first()->getKey(),
            ],
            'users' => [
                'id' => $actor->getKey(),
            ],
        ])
        ->assertCreated();

    $application = Application::with('people.incomes')->firstWhere('guid', $response->json('application.guid'));

    expect($application->people->pluck('incomes')->flatten(1)->contains(function (Income $income) {
        return $income->employment_contact_phone === '0400000111'
            && $income->employer_name === 'Nodifi Pty Ltd'
            && $income->employment_contact_person === 'Jordan Mutton';
    }))->toBeTrue();
});

dataset('applicationIncomeProvider', function () {
    yield 'PAYG' => ['mycrm-2521440', '12-28', 'people', 1];

    yield 'Self employed' => ['mycrm-2521440', '12-29', 'people', 1];

    yield 'Not employed' => ['mycrm-2521457-not-employed', '12-2', 'people', 1];

    yield 'Company' => ['mycrm-2521439-company-applicant', '12-30', 'businesses', 1];

    yield 'Real estate asset' => ['mycrm-2521439-company-applicant', '12-21', 'assets', 1];
});
