<?php

declare(strict_types=1);

use App\Enums\Platform;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Kinds;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);
});

it('authorises the endpoint', function () {
    $this->application
        ->owner()
        ->associate($this->resolveActor('admin'))
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-guarantor', [
            'application' => $this->application,
        ]),
        data: [
            'firstName' => 'Test',
            'lastName' => 'User',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertForbidden();
});

it('adds an individual as a new guarantor', function () {
    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-guarantor', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => 'Max',
            'lastName' => 'String',
            'phone' => '0412312323',
            'email' => 'test@gmail.com',
            'purpose' => 'Guarantor',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    $part = $this->application->loan->childParts->first();
    $person = $part->child;

    expect($this->application->loan->childParts)->toHaveCount(1)
        ->and($part)
        ->kind_type->toBe(Kinds\Part::guarantor())
        ->metadata->purpose->toBe('Guarantor')
        ->and($person)
        ->kind_type->toBe(Kinds\Person::individual())
        ->first_name->toBe('Max')
        ->last_name->toBe('String')
        ->mobile_phone->toBe('0412312323')
        ->email->toBe('test@gmail.com');
});

it('adds an existing person as a guarantor', function () {
    $this->application->people()->save($person = Person::factory()->create());

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-guarantor', [
            'application' => $this->application->guid,
        ]),
        data: [
            'applicableEntityType' => 'person',
            'entityId' => (string) $person->id,
            'purpose' => 'Guarantor',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($this->application->loan->childParts)->toHaveCount(1)
        ->and($this->application->loan->childParts->first())
        ->kind_type->toBe(Kinds\Part::guarantor())
        ->and($this->application->loan->childParts->first()->child)
        ->id->toBe($person->id);
});

it('sets empty purpose when purpose is null', function () {
    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-guarantor', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => 'Test',
            'lastName' => 'User',
            'purpose' => null,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($this->application->loan->childParts->first())
        ->kind_type->toBe(Kinds\Part::guarantor())
        ->metadata->purpose->toBe('');
});

it('creates a person and linked individual as a guarantor on CRM groups', function () {
    $group = Group::factory()->newcrm()->create();

    $this->actor = User::factory()
        ->active()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->create();

    Passport::actingAs($this->actor);

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
        'group_id' => $group->id,
    ]);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-guarantor', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => 'Max',
            'lastName' => 'String',
            'phone' => '0412312323',
            'email' => 'test@gmail.com',
            'purpose' => 'Guarantor',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    $person = $this->application->loan->childParts->first()->child;
    $individual = Individual::find($person->individual_id);

    expect($person)
        ->first_name->toBe('Max')
        ->last_name->toBe('String')
        ->individual_id->not->toBeNull()
        ->and($individual)
        ->first_name->toBe('Max')
        ->last_name->toBe('String')
        ->owning_user_id->toBe($this->actor->id)
        ->owning_broker_group_id->toBe($this->actor->default_group_id);
});

it('associates an existing individual as a guarantor on CRM groups', function () {
    $group = Group::factory()->newcrm()->create();

    $this->actor = User::factory()
        ->active()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->create();

    Passport::actingAs($this->actor);

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
        'group_id' => $group->id,
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->actor->defaultGroup)
        ->create([
            'first_name' => 'Existing',
            'last_name' => 'Individual',
        ]);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-guarantor', [
            'application' => $this->application->guid,
        ]),
        data: [
            'applicableEntityType' => 'individual',
            'entityId' => (string) $individual->id,
            'purpose' => 'Guarantor',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($this->application->loan->childParts->first()->child)
        ->individual_id->toBe($individual->id);
});

it('does not prevent duplicate individuals on CRM groups', function () {
    $group = Group::factory()->newcrm()->create();

    $this->actor = User::factory()
        ->active()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->create();

    Passport::actingAs($this->actor);

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
        'group_id' => $group->id,
    ]);

    Individual::factory()
        ->ownedByBrokerGroup($this->actor->defaultGroup)
        ->create([
            'first_name' => 'Duplicate',
            'last_name' => 'Person',
        ]);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-guarantor', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => 'Duplicate',
            'lastName' => 'Person',
            'purpose' => 'Guarantor',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($this->application->loan->childParts->first()->child)
        ->first_name->toBe('Duplicate')
        ->individual_id->not->toBeNull();
});

it('allows customer portal users to add a person guarantor without name fields', function () {
    $group = Group::factory()->create();

    $this->actor = User::factory()
        ->active()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->create([
            'platform' => Platform::CustomerPortal,
        ]);

    Passport::actingAs($this->actor);

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
        'group_id' => $group->id,
    ]);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-guarantor', [
            'application' => $this->application->guid,
        ]),
        data: [
            'purpose' => 'Guarantor',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($this->application->loan->childParts)->toHaveCount(1)
        ->and($this->application->loan->childParts->first())
        ->kind_type->toBe(Kinds\Part::guarantor());
});

it('requires name fields for CRM users adding a person guarantor', function () {
    $group = Group::factory()->newcrm()->create();

    $this->actor = User::factory()
        ->active()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->create();

    Passport::actingAs($this->actor);

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
        'group_id' => $group->id,
    ]);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-guarantor', [
            'application' => $this->application->guid,
        ]),
        data: [
            'purpose' => 'Guarantor',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields(
            'firstName',
            'lastName',
        );
});
