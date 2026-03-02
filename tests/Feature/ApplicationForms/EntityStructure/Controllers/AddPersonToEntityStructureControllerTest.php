<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
use App\Models\Application\Application;
use App\Models\Application\Business;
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

    $this->application = Application::factory()
        ->withLoan()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);
});

it('authorises the endpoint', function () {
    $notYourApplication = Application::factory()
        ->withLoan()
        ->create([
            'owner_user_id' => $this->resolveActor('group_app_manager')->id,
        ]);

    $applicantPart = AddApplicationPart::make($notYourApplication)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-person', [
            'application' => $notYourApplication->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'firstName' => 'Test',
            'lastName' => 'User',
            'partKindId' => Kinds\Part::director(),
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertForbidden();
});

it('adds a new person to a parent part', function () {
    $applicantPart = AddApplicationPart::make($this->application)
        ->add($applicant = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-person', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'firstName' => 'Happy',
            'lastName' => 'Person',
            'partKindId' => Kinds\Part::director(),
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($applicant->childParts)->toHaveCount(1)
        ->and($applicant->childParts[0])
        ->kind_type->toBe(Kinds\Part::director())
        ->and($applicant->childParts[0]->child)
        ->kind_type->toBe(Kinds\Person::individual())
        ->first_name->toBe('Happy')
        ->last_name->toBe('Person');
});

it('adds an existing person to a parent part', function () {
    $applicantPart = AddApplicationPart::make($this->application)
        ->add($applicant = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    $this->application->people()->save($person = Person::factory()->create([
        'first_name' => 'Ford',
        'last_name' => 'Prefect',
    ]));

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-person', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'applicableEntityType' => 'person',
            'entityId' => (string) $person->id,
            'partKindId' => Kinds\Part::director(),
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($applicant->childParts)->toHaveCount(1)
        ->and($applicant->childParts[0])
        ->kind_type->toBe(Kinds\Part::director())
        ->and($applicant->childParts[0]->child)
        ->id->toBe($person->id)
        ->first_name->toBe('Ford')
        ->last_name->toBe('Prefect');
});

it('fails with validation errors for missing required fields', function () {
    $applicantPart = AddApplicationPart::make($this->application)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-person', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields('partKindId');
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

    $applicantPart = AddApplicationPart::make($this->application)
        ->add($applicant = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-person', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'firstName' => 'Yeet',
            'lastName' => 'Yeetface',
            'phone' => '0411111111',
            'email' => 'yeet@example.com',
            'partKindId' => Kinds\Part::director(),
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    $person = $applicant->childParts->first()->child;
    $individual = Individual::find($person->individual_id);

    expect($person)
        ->first_name->toBe('Yeet')
        ->last_name->toBe('Yeetface')
        ->mobile_phone->toBe('0411111111')
        ->email->toBe('yeet@example.com')
        ->individual_id->not->toBeNull()
        ->and($individual)
        ->first_name->toBe('Yeet')
        ->last_name->toBe('Yeetface')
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
        'group_id' => $group->id,
    ]);

    $applicantPart = AddApplicationPart::make($this->application)
        ->add($applicant = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->actor->defaultGroup)
        ->create([
            'first_name' => 'Existing',
            'last_name' => 'Individual',
        ]);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-person', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'applicableEntityType' => 'individual',
            'entityId' => (string) $individual->id,
            'partKindId' => Kinds\Part::director(),
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($applicant->childParts->first()->child)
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

    $applicantPart = AddApplicationPart::make($this->application)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    Individual::factory()
        ->ownedByBrokerGroup($this->actor->defaultGroup)
        ->create([
            'first_name' => 'Duplicate',
            'last_name' => 'Person',
        ]);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-person', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'firstName' => 'Duplicate',
            'lastName' => 'Person',
            'partKindId' => Kinds\Part::director(),
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($applicantPart->child->childParts->first()->child)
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
        'group_id' => $group->id,
    ]);

    $applicantPart = AddApplicationPart::make($this->application)
        ->add($applicant = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    $this->application->people()->save($person = Person::factory()->create([
        'last_name' => 'Prefect',
    ]));

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-person', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'applicableEntityType' => 'person',
            'entityId' => (string) $person->id,
            'partKindId' => Kinds\Part::director(),
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($applicant->childParts->first()->child)
        ->id->toBe($person->id)
        ->individual_id->toBeNull();
});

it('creates a financial scorecard for an SPV person', function () {
    $application = Application::factory()->withLoan()->commercialLending()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $applicantPart = AddApplicationPart::make($application)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-person', [
            'application' => $application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'firstName' => 'Max',
            'lastName' => 'String',
            'phone' => '0412312323',
            'email' => 'test@gmail.com',
            'partKindId' => Kinds\Part::specialPurposeVehicle(),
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

it('requires partKindId when part route parameter exists', function () {
    $applicantPart = AddApplicationPart::make($this->application)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-person', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'firstName' => 'Test',
            'lastName' => 'User',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields('partKindId');
});

it('rejects a person from a different application', function () {
    $applicantPart = AddApplicationPart::make($this->application)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    $otherApplication = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $otherApplication->people()->save($person = Person::factory()->create());

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-person', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'applicableEntityType' => 'person',
            'entityId' => (string) $person->id,
            'partKindId' => Kinds\Part::director(),
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields('entityId');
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

    $applicantPart = AddApplicationPart::make($application)
        ->add($applicant = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($applicationGroup)
        ->create([
            'first_name' => 'Admin',
            'last_name' => 'Selected',
        ]);

    $this->actor = $this->resolveActor('admin');
    Passport::actingAs($this->actor);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-person', [
            'application' => $application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'applicableEntityType' => 'individual',
            'entityId' => (string) $individual->id,
            'partKindId' => Kinds\Part::director(),
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($applicant->childParts->first()->child)
        ->individual_id->toBe($individual->id);
});

it('allows an admin to add a new person on a different group application', function () {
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

    $applicantPart = AddApplicationPart::make($application)
        ->add($applicant = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    $this->actor = $this->resolveActor('admin');
    Passport::actingAs($this->actor);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-person', [
            'application' => $application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'firstName' => 'Admin',
            'lastName' => 'Created',
            'partKindId' => Kinds\Part::director(),
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($applicant->childParts)->toHaveCount(1)
        ->and($applicant->childParts->first()->child)
        ->first_name->toBe('Admin')
        ->last_name->toBe('Created');
});
