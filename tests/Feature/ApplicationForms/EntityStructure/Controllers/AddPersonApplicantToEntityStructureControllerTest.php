<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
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
        uri: route('api.v2.applications.forms.entity-structure.add-person-applicant', [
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

it('adds an individual as a new applicant', function () {
    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => 'Max',
            'lastName' => 'String',
            'phone' => '0412312323',
            'email' => 'test@gmail.com',
            'purpose' => 'Primary',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    $part = $this->application->loan->childParts->first();
    $person = $part->child;

    expect($this->application->loan->childParts)->toHaveCount(1)
        ->and($part)
        ->kind_type->toBe(Kinds\Part::applicant())
        ->metadata->purpose->toBe('Primary')
        ->and($person)
        ->kind_type->toBe(Kinds\Person::individual())
        ->first_name->toBe('Max')
        ->last_name->toBe('String')
        ->mobile_phone->toBe('0412312323')
        ->email->toBe('test@gmail.com');
});

it('adds an existing person as an applicant', function () {
    $this->application->people()->save($person = Person::factory()->create());

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'applicableEntityType' => 'person',
            'entityId' => (string) $person->id,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($this->application->loan->childParts)->toHaveCount(1)
        ->and($this->application->loan->childParts->first()->child)
        ->id->toBe($person->id);
});

it('returns 422 when application already has an applicant', function () {
    $person = Person::factory()->create(['application_id' => $this->application->id]);

    AddApplicationPart::make($this->application)
        ->add($person)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => 'Another',
            'lastName' => 'Person',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields('application');
});

it('creates a financial scorecard for the individual', function () {
    $application = Application::factory()->withLoan()->commercialLending()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-applicant', [
            'application' => $application->guid,
        ]),
        data: [
            'firstName' => 'Max',
            'lastName' => 'String',
            'phone' => '0412312323',
            'email' => 'test@gmail.com',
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
        uri: route('api.v2.applications.forms.entity-structure.add-person-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'email' => 'not-an-email',
            'purpose' => str_repeat('a', 256),
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields('email', 'purpose');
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
        'group_id' => $group->id,
    ]);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => 'Max',
            'lastName' => 'String',
            'phone' => '0412312323',
            'email' => 'test@gmail.com',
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
        uri: route('api.v2.applications.forms.entity-structure.add-person-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'firstName' => 'Duplicate',
            'lastName' => 'Person',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($this->application->loan->childParts->first()->child)
        ->first_name->toBe('Duplicate')
        ->individual_id->not->toBeNull();
});

it('allows an admin to associate an individual owned by the application group', function () {
    $applicationGroup = Group::factory()->newcrm()->create();

    $applicationOwner = User::factory()
        ->active()
        ->for($applicationGroup, 'defaultGroup')
        ->hasAttached($applicationGroup)
        ->create();

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $applicationOwner->id,
        'group_id' => $applicationGroup->id,
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($applicationGroup)
        ->create([
            'first_name' => 'Admin',
            'last_name' => 'Selected',
        ]);

    $this->actor = $this->resolveActor('admin');
    Passport::actingAs($this->actor);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-applicant', [
            'application' => $application->guid,
        ]),
        data: [
            'applicableEntityType' => 'individual',
            'entityId' => (string) $individual->id,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($application->loan->childParts->first()->child)
        ->individual_id->toBe($individual->id);
});

it('allows an admin to add a new person applicant on a different group application', function () {
    $applicationGroup = Group::factory()->newcrm()->create();

    $applicationOwner = User::factory()
        ->active()
        ->for($applicationGroup, 'defaultGroup')
        ->hasAttached($applicationGroup)
        ->create();

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $applicationOwner->id,
        'group_id' => $applicationGroup->id,
    ]);

    $this->actor = $this->resolveActor('admin');
    Passport::actingAs($this->actor);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-person-applicant', [
            'application' => $application->guid,
        ]),
        data: [
            'firstName' => 'Admin',
            'lastName' => 'Created',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($application->loan->childParts->first()->child)
        ->first_name->toBe('Admin')
        ->last_name->toBe('Created');
});
