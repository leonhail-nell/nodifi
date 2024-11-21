<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    Passport::actingAs($this->actor);
});

it('changes the role to a non-borrowing spouse', function () {
    $application = Application::factory()->consumerJoint()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $person = $application->primaryApplicant();

    patchJson(
        uri: route('api.v2.applications.forms.people.change-role', [
            'application' => $application->guid,
            'person' => $person->id,
        ]),
        data: [
            'partKind' => Kinds\Part::nonBorrowingSpouse()->value,
        ]
    )
        ->assertOk();

    expect($person->refresh()->parentParts)
        ->toHaveCount(1)
        ->first()->kind_type->toBe(Kinds\Part::nonBorrowingSpouse());
});

it('changes the role to an applicant', function () {
    $application = Application::factory()->consumerIndividualNbs()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $person = $application->people->first->isNonBorrower();

    patchJson(
        uri: route('api.v2.applications.forms.people.change-role', [
            'application' => $application->guid,
            'person' => $person->id,
        ]),
        data: [
            'partKind' => Kinds\Part::applicant()->value,
        ]
    )
        ->assertOk();

    expect($person->refresh()->parentParts)
        ->toHaveCount(1)
        ->first()->kind_type->toBe(Kinds\Part::applicant());
});

it('validates the payload', function () {
    $application = Application::factory()->consumerIndividualNbs()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $person = $application->people->first->isNonBorrower();

    patchJson(
        uri: route('api.v2.applications.forms.people.change-role', [
            'application' => $application->guid,
            'person' => $person->id,
        ]),
        data: [
            'partKind' => Kinds\Part::specialPurposeVehicle()->value,
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields('partKind');

    patchJson(
        uri: route('api.v2.applications.forms.people.change-role', [
            'application' => $application->guid,
            'person' => $person->id,
        ]),
        data: []
    )
        ->assertUnprocessable()
        ->assertValidationFields('partKind');
});

it('fails when removing the only applicant', function () {
    $application = Application::factory()->consumerIndividualNbs()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $person = $application->primaryApplicant();

    patchJson(
        uri: route('api.v2.applications.forms.people.change-role', [
            'application' => $application->guid,
            'person' => $person->id,
        ]),
        data: [
            'partKind' => Kinds\Part::nonBorrowingSpouse()->value,
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields('person');

    expect($person->refresh()->parentParts)
        ->toHaveCount(1)
        ->first()->kind_type->toBe(Kinds\Part::applicant());
});
