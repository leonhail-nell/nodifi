<?php

declare(strict_types=1);

use App\Enums\ApplicableEntityType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
        'group_id' => $this->actor->default_group_id,
    ]);
});

it('returns a successful response', function () {
    actingAs($this->actor);

    getJson(
        route('api.v2.applications.available-contacts', [
            'application' => $this->application->guid,
        ]),
    )
        ->assertOk();
});

it('returns the expected json structure', function () {
    actingAs($this->actor);

    Person::factory()->for($this->application)->create([
        'first_name' => 'John',
        'last_name' => 'Doe',
        'middle_name' => 'William',
        'email' => 'john.doe@example.com',
        'mobile_phone' => '0412345678',
    ]);

    getJson(
        route('api.v2.applications.available-contacts', [
            'application' => $this->application->guid,
        ]),
    )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(1)
            ->{0}->type->toBe(ApplicableEntityType::Person->value)
            ->{0}->title->toBe('John William Doe')
            ->{0}->subtitles->toContain('0412345678')
            ->{0}->subtitles->toContain('john.doe@example.com')
        );
});

it('accepts filter query parameters', function () {
    actingAs($this->actor);

    Person::factory()->for($this->application)->create([
        'first_name' => 'John',
        'last_name' => 'Doe',
    ]);

    Person::factory()->for($this->application)->create([
        'first_name' => 'Jane',
        'last_name' => 'Smith',
    ]);

    getJson(
        route('api.v2.applications.available-contacts', [
            'application' => $this->application->guid,
            'firstName' => 'john',
            'lastName' => 'doe',
        ]),
    )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(1)
        );
});

it('validates parentPartId is required when partKindId is provided', function () {
    actingAs($this->actor);

    getJson(
        route('api.v2.applications.available-contacts', [
            'application' => $this->application->guid,
            'partKindId' => (string) Part::director(),
        ]),
    )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['parentPartId']);
});

it('validates partKindId is required when parentPartId is provided', function () {
    actingAs($this->actor);

    $person = Person::factory()->for($this->application)->create();

    $part = AddApplicationPart::make($this->application)
        ->add($person)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    getJson(
        route('api.v2.applications.available-contacts', [
            'application' => $this->application->guid,
            'parentPartId' => $part->id,
        ]),
    )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['partKindId']);
});

it('accepts both parentPartId and partKindId together', function () {
    actingAs($this->actor);

    $person = Person::factory()->for($this->application)->create([
        'first_name' => 'John',
        'last_name' => 'Doe',
    ]);

    $part = AddApplicationPart::make($this->application)
        ->add(Business::factory()
            ->for($this->application)
            ->commercialCompany()
            ->create()
        )
        ->toLoan()
        ->as(Part::specialPurposeVehicle())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($person)
        ->toLoan()
        ->as(Part::specialPurposeVehicle())
        ->save();

    getJson(
        route('api.v2.applications.available-contacts', [
            'application' => $this->application->guid,
            'parentPartId' => $part->id,
            'partKindId' => (string) Part::director(),
        ]),
    )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(1)
            ->{0}->type->toBe(ApplicableEntityType::Person->value)
            ->{0}->title->toContain('John')
            ->{0}->title->toContain('Doe')
        );
});
