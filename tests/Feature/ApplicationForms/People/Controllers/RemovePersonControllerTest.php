<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use App\Nodifi\Support\PartTree\PartTree;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    Passport::actingAs($this->actor);
});

it('removes a person from the application without deleting it', function () {
    $application = Application::factory()->consumerJoint()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $person = $application->primaryApplicant();

    patchJson(route('api.v2.applications.forms.people.remove', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertNoContent();

    expect($application->refresh()->people)
        ->toHaveCount(2)
        ->filter->isApplicant()->toHaveCount(1);
});

it('doesnt remove the person if it is the only applicant', function () {
    $application = Application::factory()->consumerIndividualNbs()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $person = $application->primaryApplicant();

    patchJson(route('api.v2.applications.forms.people.remove', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertUnprocessable()
        ->assertValidationFields('person');

    expect($application->refresh()->people)
        ->toHaveCount(2)
        ->filter(fn ($person) => $person->parentParts->isNotEmpty())->toHaveCount(2);
});

it('doesnt remove the person if it is the only person', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $person = $application->primaryApplicant();

    patchJson(route('api.v2.applications.forms.people.remove', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertUnprocessable()
        ->assertValidationFields('person');

    expect($application->refresh()->people)
        ->toHaveCount(1)
        ->filter(fn ($person) => $person->parentParts->isNotEmpty())->toHaveCount(1);
});

it('has no effect when removing a person that is already removed', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $person = $application->people()->save(
        Person::factory()->create()
    );

    patchJson(route('api.v2.applications.forms.people.remove', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertNoContent();

    expect($application->refresh()->people)
        ->toHaveCount(2)
        ->filter(fn ($person) => $person->parentParts->isNotEmpty())->toHaveCount(1);
});

it('only removes people from the loan', function () {
    $application = Application::factory()->consumerIndividualNbs()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $applicant = $application->people->first->isApplicant();

    $person = $application->people->first->isNonBorrower();

    AddApplicationPart::make($application)
        ->add($person)
        ->to($applicant)
        ->as(Part::director())
        ->save();

    patchJson(route('api.v2.applications.forms.people.remove', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertNoContent();

    expect($application->refresh()->people)
        ->toHaveCount(2)
        ->filter(fn ($person) => $person->parentParts->isNotEmpty())->toHaveCount(2);
    expect($person->refresh()->parentParts)
        ->toHaveCount(1)
        ->first()->kindType->value->toBe(Part::director()->value);
});

it('only removes people from empty application', function () {
    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $person = $application->people()->save(
        Person::factory()->make()
    );

    patchJson(route('api.v2.applications.forms.people.remove', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertNoContent();

    expect($application->refresh()->people)->toHaveCount(1);
    expect($person->refresh()->parentParts)->toBeEmpty();
});

it('removes a person and detaches living expense relationship', function () {
    $application = Application::factory()->consumerJoint()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $person = $application->primaryApplicant();

    FinancialObject::from(Expense::factory()->livingExpenses()->create())
        ->attachParties(PartTree::make($application)->people());

    expect($person->expenses->first->isLivingExpense()?->exists)
        ->toBeTrue();

    patchJson(route('api.v2.applications.forms.people.remove', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertNoContent();

    expect($person->refresh()->expenses->first->isLivingExpense()?->exists)
        ->toBeFalsy();
});
