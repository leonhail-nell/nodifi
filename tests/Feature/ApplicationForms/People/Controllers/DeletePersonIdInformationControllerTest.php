<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Controllers;

use App\ApplicationForms\Enums\IdInformationType;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Enum\Values\State;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Date::setTestNow('2023-08-02');

    $this->actor = $this->resolveActor('admin');

    $this->application = Application::create();

    $this->person = $this->application->people()->save(
        Person::factory()->create([
            'drivers_licence_number' => 'DL123456',
            'drivers_licence_expiry' => '2025-12-31',
            'drivers_licence_state' => State::victoria()->value,
            'drivers_licence_card_number' => 'CARD123',
            'medicare_number' => '1234567890',
            'medicare_expiry' => '2025-12-31',
            'medicare_position_on_card' => 1,
            'medicare_colour_of_card' => MedicareColourOfCard::green()->value,
            'passport_number' => 'PA123456',
            'passport_expiry' => '2025-12-31',
            'passport_issue_date' => '2020-01-01',
            'passport_country_of_issue' => Country::australia()->value,
            'proof_of_age_card_number' => 'POA123',
            'proof_of_age_card_state' => State::southAustralia()->value,
        ])
    );
});

it('authenticates the endpoint', function () {
    deleteJson(route('api.v2.applications.forms.people.id-information.delete', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'idType' => IdInformationType::DriversLicence->value,
    ])
        ->assertUnauthorized();
});

it('authorises the endpoint', function () {
    deleteJson(route('api.v2.applications.forms.people.id-information.delete', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'idType' => IdInformationType::DriversLicence->value,
    ], $this->authenticateAs($this->resolveActor('user')))
        ->assertForbidden();
});

it('validates the idType field is required', function () {
    deleteJson(route('api.v2.applications.forms.people.id-information.delete', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [], $this->authenticateAsActor())
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['idType' => 'The id type field is required.']);
});

it('validates the idType field is a valid enum value', function () {
    deleteJson(route('api.v2.applications.forms.people.id-information.delete', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'idType' => 'invalid-type',
    ], $this->authenticateAsActor())
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['idType']);
});

it('deletes drivers licence information successfully', function () {
    deleteJson(route('api.v2.applications.forms.people.id-information.delete', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'idType' => IdInformationType::DriversLicence->value,
    ], $this->authenticateAsActor())
        ->assertNoContent();

    assertDatabaseHas(Person::class, [
        'id' => $this->person->id,
        'drivers_licence_number' => null,
        'drivers_licence_expiry' => null,
        'drivers_licence_state' => null,
        'drivers_licence_card_number' => null,
        'medicare_number' => '1234567890',
        'passport_number' => 'PA123456',
        'proof_of_age_card_number' => 'POA123',
    ]);
});

it('deletes medicare information successfully', function () {
    deleteJson(route('api.v2.applications.forms.people.id-information.delete', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'idType' => IdInformationType::Medicare->value,
    ], $this->authenticateAsActor())
        ->assertNoContent();

    assertDatabaseHas(Person::class, [
        'id' => $this->person->id,
        'medicare_number' => null,
        'medicare_expiry' => null,
        'medicare_position_on_card' => null,
        'medicare_colour_of_card' => null,
        'drivers_licence_number' => 'DL123456',
        'passport_number' => 'PA123456',
        'proof_of_age_card_number' => 'POA123',
    ]);
});

it('deletes passport information successfully', function () {
    deleteJson(route('api.v2.applications.forms.people.id-information.delete', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'idType' => IdInformationType::Passport->value,
    ], $this->authenticateAsActor())
        ->assertNoContent();

    assertDatabaseHas(Person::class, [
        'id' => $this->person->id,
        'passport_number' => null,
        'passport_expiry' => null,
        'passport_issue_date' => null,
        'passport_country_of_issue' => null,
        'drivers_licence_number' => 'DL123456',
        'medicare_number' => '1234567890',
        'proof_of_age_card_number' => 'POA123',
    ]);
});

it('deletes proof of age information successfully', function () {
    deleteJson(route('api.v2.applications.forms.people.id-information.delete', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'idType' => IdInformationType::ProofOfAge->value,
    ], $this->authenticateAsActor())
        ->assertNoContent();

    assertDatabaseHas(Person::class, [
        'id' => $this->person->id,
        'proof_of_age_card_number' => null,
        'proof_of_age_card_state' => null,
        'drivers_licence_number' => 'DL123456',
        'medicare_number' => '1234567890',
        'passport_number' => 'PA123456',
    ]);
});

it('handles deletion when id information is already null', function () {
    $personWithNulls = $this->application->people()->save(
        Person::factory()->create([
            'drivers_licence_number' => null,
            'drivers_licence_expiry' => null,
            'drivers_licence_state' => null,
            'drivers_licence_card_number' => null,
            'medicare_number' => '1234567890',
        ])
    );

    deleteJson(route('api.v2.applications.forms.people.id-information.delete', [
        'application' => $this->application->guid,
        'person' => $personWithNulls->id,
    ]), [
        'idType' => IdInformationType::DriversLicence->value,
    ], $this->authenticateAsActor())
        ->assertNoContent();

    assertDatabaseHas(Person::class, [
        'id' => $personWithNulls->id,
        'drivers_licence_number' => null,
        'drivers_licence_expiry' => null,
        'drivers_licence_state' => null,
        'drivers_licence_card_number' => null,
        'medicare_number' => '1234567890',
    ]);
});
