<?php

declare(strict_types=1);

use App\ApplicationForms\Enums\ContactType;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()->create([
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
            ->{0}->contactType->toBe(ContactType::Person->value)
            ->{0}->firstName->toBe('John')
            ->{0}->lastName->toBe('Doe')
            ->{0}->middleName->toBe('William')
            ->{0}->email->toBe('john.doe@example.com')
            ->{0}->phone->toBe('0412345678')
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
