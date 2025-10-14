<?php

declare(strict_types=1);

use App\Actions\Applications\CommitToTerm;
use App\Enums\TermSlug;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Models\Application\Term;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('commits a person to a term', function () {
    $action = app(CommitToTerm::class);

    $application = Application::factory()
        ->owned($user = User::factory()->create())
        ->create();

    $person = $application
        ->people()
        ->save(Person::factory()->create());

    $commitment = $action->__invoke(
        application: $application,
        committer: $user,
        committed: $person,
        termSlug: TermSlug::DocumentCollection,
    );

    expect($commitment->refresh())
        ->id->not->toBeNull()
        ->committer_user_id->toBe($user->id)
        ->application_id->toBe($application->id)
        ->committedPeople->toHaveCount(1)
        ->committedPeople->get(0)->id->toBe($person->id)
        ->committedBusinesses->toHaveCount(0)
        ->committedUsers->toHaveCount(0)
        ->terms->toHaveCount(1)
        ->terms->get(0)->slug->toBe(TermSlug::DocumentCollection->value);
});

it('rejects a term for a person', function () {
    $action = app(CommitToTerm::class);

    $application = Application::factory()
        ->owned($user = User::factory()->create())
        ->create();

    $person = $application
        ->people()
        ->save(Person::factory()->create());

    $commitment = $action->__invoke(
        application: $application,
        committer: $user,
        committed: $person,
        termSlug: TermSlug::DocumentCollection,
    );

    expect($commitment->refresh())
        ->id->not->toBeNull()
        ->terms->toHaveCount(1);

    $result = $action->__invoke(
        application: $application,
        committer: $user,
        committed: $person,
        termSlug: TermSlug::DocumentCollection,
        isTermAccepted: false,
    );

    expect($result)->toBeNull();
    expect($person->refresh()->commitments)->toHaveCount(0);
});

it('commits a business to a term', function () {
    $action = app(CommitToTerm::class);

    $application = Application::factory()
        ->owned($user = User::factory()->create())
        ->create();

    $business = $application
        ->businesses()
        ->save(Business::factory()->create());

    $commitment = $action->__invoke(
        application: $application,
        committer: $user,
        committed: $business,
        termSlug: TermSlug::DocumentCollection,
    );

    expect($commitment->refresh())
        ->id->not->toBeNull()
        ->committer_user_id->toBe($user->id)
        ->application_id->toBe($application->id)
        ->committedPeople->toHaveCount(0)
        ->committedBusinesses->toHaveCount(1)
        ->committedBusinesses->get(0)->id->toBe($business->id)
        ->committedUsers->toHaveCount(0)
        ->terms->toHaveCount(1)
        ->terms->get(0)->slug->toBe(TermSlug::DocumentCollection->value);
});

it('rejects a term for a business', function () {
    $action = app(CommitToTerm::class);

    $application = Application::factory()
        ->owned($user = User::factory()->create())
        ->create();

    $business = $application
        ->businesses()
        ->save(Business::factory()->create());

    $commitment = $action->__invoke(
        application: $application,
        committer: $user,
        committed: $business,
        termSlug: TermSlug::DocumentCollection,
    );

    expect($commitment->refresh())
        ->id->not->toBeNull()
        ->terms->toHaveCount(1);

    $result = $action->__invoke(
        application: $application,
        committer: $user,
        committed: $business,
        termSlug: TermSlug::DocumentCollection,
        isTermAccepted: false,
    );

    expect($result)->toBeNull();
    expect($business->refresh()->commitments)->toHaveCount(0);
});

it('commits a user to a term', function () {
    $action = app(CommitToTerm::class);

    $application = Application::factory()
        ->owned($committer = User::factory()->create())
        ->create();

    $committedUser = User::factory()->create();

    $application
        ->users()
        ->attach($committedUser);

    $commitment = $action->__invoke(
        application: $application,
        committer: $committer,
        committed: $committedUser,
        termSlug: TermSlug::DocumentCollection,
    );

    expect($commitment->refresh())
        ->id->not->toBeNull()
        ->committer_user_id->toBe($committer->id)
        ->application_id->toBe($application->id)
        ->committedPeople->toHaveCount(0)
        ->committedBusinesses->toHaveCount(0)
        ->committedUsers->toHaveCount(1)
        ->committedUsers->get(0)->id->toBe($committedUser->id)
        ->terms->toHaveCount(1)
        ->terms->get(0)->slug->toBe(TermSlug::DocumentCollection->value);
});

it('rejects a term for a user', function () {
    $action = app(CommitToTerm::class);

    $application = Application::factory()
        ->owned($committer = User::factory()->create())
        ->create();

    $committedUser = User::factory()->create();

    $application
        ->users()
        ->attach($committedUser);

    $commitment = $action->__invoke(
        application: $application,
        committer: $committer,
        committed: $committedUser,
        termSlug: TermSlug::DocumentCollection,
    );

    expect($commitment->refresh())
        ->id->not->toBeNull()
        ->terms->toHaveCount(1);

    $result = $action->__invoke(
        application: $application,
        committer: $committer,
        committed: $committedUser,
        termSlug: TermSlug::DocumentCollection,
        isTermAccepted: false,
    );

    expect($result)->toBeNull();
    expect($committedUser->refresh()->committedCommitments)->toHaveCount(0);
});

it('fails when a person is not attached to the application', function () {
    $action = app(CommitToTerm::class);

    $application = Application::factory()
        ->owned($user = User::factory()->create())
        ->create();

    $person = Person::factory()->create();

    expect(fn () => $action->__invoke(
        application: $application,
        committer: $user,
        committed: $person,
        termSlug: TermSlug::DocumentCollection,
    ))->toThrow(RuntimeException::class);
});

it('fails when a business is not attached to the application', function () {
    $action = app(CommitToTerm::class);

    $application = Application::factory()
        ->owned($user = User::factory()->create())
        ->create();

    $business = Business::factory()->create();

    expect(fn () => $action->__invoke(
        application: $application,
        committer: $user,
        committed: $business,
        termSlug: TermSlug::DocumentCollection,
    ))->toThrow(RuntimeException::class);
});

it('fails when a user is not attached to the application', function () {
    $action = app(CommitToTerm::class);

    $application = Application::factory()
        ->owned($committer = User::factory()->create())
        ->create();

    $committedUser = User::factory()->create();

    expect(fn () => $action->__invoke(
        application: $application,
        committer: $committer,
        committed: $committedUser,
        termSlug: TermSlug::DocumentCollection,
    ))->toThrow(RuntimeException::class);
});

it('fails when the term does not exist', function () {
    $action = app(CommitToTerm::class);

    $application = Application::factory()
        ->owned($user = User::factory()->create())
        ->create();

    $person = $application
        ->people()
        ->save(Person::factory()->create());

    Term::query()
        ->forSlug(TermSlug::Test1)
        ->update([
            'slug' => 'foobar',
        ]);

    expect(fn () => $action->__invoke(
        application: $application,
        committer: $user,
        committed: $person,
        termSlug: TermSlug::Test1,
    ))->toThrow(RuntimeException::class);

    Term::query()
        ->whereSlug('foobar')
        ->update([
            'slug' => TermSlug::Test1->value,
        ]);
});

it('can commit the application owner to a term', function () {
    $action = app(CommitToTerm::class);

    $application = Application::factory()
        ->owned($user = User::factory()->create())
        ->create();

    $commitment = $action->__invoke(
        application: $application,
        committer: $user,
        committed: $user,
        termSlug: TermSlug::Test1,
    );

    expect($commitment->refresh())
        ->id->not->toBeNull()
        ->committer_user_id->toBe($user->id)
        ->application_id->toBe($application->id)
        ->committedPeople->toHaveCount(0)
        ->committedPeople->toHaveCount(0)
        ->committedBusinesses->toHaveCount(0)
        ->committedUsers->toHaveCount(1)
        ->committedUsers->get(0)->id->toBe($user->id)
        ->terms->toHaveCount(1)
        ->terms->get(0)->slug->toBe(TermSlug::Test1->value);
});
