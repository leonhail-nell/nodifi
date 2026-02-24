<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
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
        uri: route('api.v2.applications.forms.entity-structure.add-person-spv.store', [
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

it('adds an individual as a new SPV entity', function () {
    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-spv.store', [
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
        ->kind_type->toBe(Kinds\Part::specialPurposeVehicle())
        ->metadata->purpose->toBe('Guarantor')
        ->and($person)
        ->kind_type->toBe(Kinds\Person::individual())
        ->first_name->toBe('Max')
        ->last_name->toBe('String')
        ->mobile_phone->toBe('0412312323')
        ->email->toBe('test@gmail.com');
});

it('adds an existing person as an SPV entity', function () {
    $this->application->people()->save($person = Person::factory()->create());

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-spv.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => $person->first_name,
            'lastName' => $person->last_name,
            'applicableEntityType' => 'person',
            'entityId' => (string) $person->id,
            'purpose' => 'Test',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($this->application->loan->childParts)->toHaveCount(1)
        ->and($this->application->loan->childParts->first()->child)
        ->id->toBe($person->id);
});

it('sets empty purpose when purpose is null', function () {
    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-spv.store', [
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
        ->kind_type->toBe(Kinds\Part::specialPurposeVehicle())
        ->metadata->purpose->toBe('');
});

it('creates a financial scorecard for the individual', function () {
    $application = Application::factory()->withLoan()->commercialLending()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-spv.store', [
            'application' => $application->guid,
        ]),
        data: [
            'firstName' => 'Max',
            'lastName' => 'String',
            'phone' => '0412312323',
            'email' => 'test@gmail.com',
            'purpose' => 'Test',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    $person = $application->refresh()->people->first();

    expect($person->calculators)
        ->toHaveCount(1)
        ->and($person->calculators->first())
        ->type->toBe(CalculatorType::FinancialScorecard);
});

it('fails with validation errors', function () {
    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-spv.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => '',
            'email' => 'not-an-email',
            'purpose' => str_repeat('a', 256),
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields('firstName', 'lastName', 'email', 'purpose');
});

it('creates a person and linked individual on CRM groups', function () {
    $group = Group::factory()->newcrm()->create();

    $this->actor = User::factory()
        ->active()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->create();

    Passport::actingAs($this->actor);

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-spv.store', [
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

it('associates an existing individual on CRM groups', function () {
    $group = Group::factory()->newcrm()->create();

    $this->actor = User::factory()
        ->active()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->create();

    Passport::actingAs($this->actor);

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->actor->defaultGroup)
        ->create([
            'first_name' => 'Existing',
            'last_name' => 'Individual',
        ]);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-spv.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => 'Existing',
            'lastName' => 'Individual',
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

it('returns validation error for duplicate individuals on CRM groups', function () {
    $group = Group::factory()->newcrm()->create();

    $this->actor = User::factory()
        ->active()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->create();

    Passport::actingAs($this->actor);

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    Individual::factory()
        ->ownedByBrokerGroup($this->actor->defaultGroup)
        ->create([
            'first_name' => 'Duplicate',
            'last_name' => 'Person',
        ]);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-spv.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => 'Duplicate',
            'lastName' => 'Person',
            'purpose' => 'Test',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields('duplicateChecked');
});

it('allows duplicate when duplicateChecked is true on CRM groups', function () {
    $group = Group::factory()->newcrm()->create();

    $this->actor = User::factory()
        ->active()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->create();

    Passport::actingAs($this->actor);

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    Individual::factory()
        ->ownedByBrokerGroup($this->actor->defaultGroup)
        ->create([
            'first_name' => 'Duplicate',
            'last_name' => 'Person',
        ]);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-spv.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => 'Duplicate',
            'lastName' => 'Person',
            'duplicateChecked' => true,
            'purpose' => 'Test',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($this->application->loan->childParts->first()->child)
        ->first_name->toBe('Duplicate')
        ->individual_id->not->toBeNull();
});

it('does not create an individual when using an existing person on CRM groups', function () {
    $group = Group::factory()->newcrm()->create();

    $this->actor = User::factory()
        ->active()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->create();

    Passport::actingAs($this->actor);

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $this->application->people()->save($person = Person::factory()->create());

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-spv.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => $person->first_name,
            'lastName' => $person->last_name,
            'applicableEntityType' => 'person',
            'entityId' => (string) $person->id,
            'purpose' => 'Test',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($this->application->loan->childParts->first()->child)
        ->id->toBe($person->id)
        ->individual_id->toBeNull();
});

it('does not require partKindId when no part route parameter exists', function () {
    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-spv.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => 'Test',
            'lastName' => 'User',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();
});

it('rejects a person from a different application', function () {
    $otherApplication = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $otherApplication->people()->save($person = Person::factory()->create());

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-spv.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => $person->first_name,
            'lastName' => $person->last_name,
            'applicableEntityType' => 'person',
            'entityId' => (string) $person->id,
            'purpose' => 'Test',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields('entityId');
});

it('rejects individual contact type for customer portal users', function () {
    $group = Group::factory()->newcrm()->create();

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
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-spv.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => $individual->first_name,
            'lastName' => $individual->last_name,
            'applicableEntityType' => 'individual',
            'entityId' => (string) $individual->id,
            'purpose' => 'Test',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields('applicableEntityType');
});

it('does not create an individual for customer portal users on CRM groups', function () {
    $group = Group::factory()->newcrm()->create();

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
    ]);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-spv.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => 'Portal',
            'lastName' => 'Customer',
            'phone' => '0412345678',
            'email' => 'portal@example.com',
            'purpose' => 'Test',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    $person = $this->application->loan->childParts->first()->child;

    expect($person)
        ->first_name->toBe('Portal')
        ->last_name->toBe('Customer')
        ->individual_id->toBeNull();
});
