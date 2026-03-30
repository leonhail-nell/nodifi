<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
use App\Enums\ApplicableEntityType;
use App\Enums\Platform;
use App\Enums\TrustType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Organisation;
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
        uri: route('api.v2.applications.forms.entity-structure.add-business-applicant', [
            'application' => $this->application,
        ]),
        data: [
            'entityName' => 'Test Business',
            'entityType' => Kinds\Business::company()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertForbidden();
});

it('adds a new business as applicant', function () {
    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-business-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'entityName' => 'Test Company Pty Ltd',
            'abn' => '12345678901',
            'acn' => '123456789',
            'entityType' => Kinds\Business::company()->value,
            'purpose' => 'Primary Applicant',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($this->application->loan->childParts)->toHaveCount(1)
        ->and($this->application->loan->childParts->first())
        ->kind_type->toBe(Kinds\Part::applicant())
        ->metadata->purpose->toBe('Primary Applicant')
        ->and($this->application->loan->childParts->first()->child)
        ->business_legal_name->toBe('Test Company Pty Ltd')
        ->abn_number->toBe('12345678901')
        ->acn_number->toBe('123456789');
});

it('adds an existing business as applicant', function () {
    $this->application->businesses()->save(
        $business = Business::factory()->create([
            'kind_id' => (string) Kinds\Business::company(),
            'business_legal_name' => 'Existing Business',
        ])
    );

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-business-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'organisationType' => ApplicableEntityType::Business->value,
            'entityId' => (string) $business->id,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($this->application->loan->childParts->first()->child)
        ->id->toBe($business->id)
        ->business_legal_name->toBe('Existing Business');
});

it('returns 422 when application already has an applicant', function () {
    $person = Person::factory()->create(['application_id' => $this->application->id]);

    AddApplicationPart::make($this->application)
        ->add($person)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-business-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'entityName' => 'Another Business',
            'entityType' => Kinds\Business::company()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields('application');
});

it('creates a financial scorecard', function () {
    $application = Application::factory()->withLoan()->commercialLending()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-business-applicant', [
            'application' => $application->guid,
        ]),
        data: [
            'entityName' => 'Scorecard Business',
            'abn' => '12345678901',
            'entityType' => Kinds\Business::company()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    $business = $application->refresh()->businesses->first();

    expect($business->calculators)
        ->toHaveCount(1)
        ->and($business->calculators->first())
        ->type->toBe(CalculatorType::FinancialScorecard);
});

it('fails with validation errors', function () {
    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-business-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'entityName' => '',
            'entityType' => '',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertValidationFields(
            'entityType',
        );
});

it('creates business and linked organisation on CRM groups', function () {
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
        uri: route('api.v2.applications.forms.entity-structure.add-business-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'entityName' => 'New CRM Business',
            'abn' => '99988877766',
            'acn' => '999888777',
            'entityType' => Kinds\Business::company()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    $business = $this->application->refresh()->businesses->first();
    $organisation = Organisation::find($business->organisation_id);

    expect($business)
        ->business_legal_name->toBe('New CRM Business')
        ->organisation_id->not->toBeNull()
        ->and($organisation)
        ->legal_name->toBe('New CRM Business')
        ->abn->toBe('99988877766')
        ->acn->toBe('999888777');
});

it('allows duplicate ABN on non-CRM broker groups', function () {
    $group = Group::factory()->create();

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

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create(['abn' => '12345678901']);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-business-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'entityName' => 'Different Name',
            'abn' => '12345678901',
            'entityType' => Kinds\Business::company()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();
});

it('rejects duplicate ABN for CRM users on the same broker group', function () {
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

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create(['abn' => '12345678901']);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-business-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'entityName' => 'Different Name',
            'abn' => '12345678901',
            'entityType' => Kinds\Business::company()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields('abn');
});

it('allows duplicate ABN for customer portal users on CRM broker groups', function () {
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
        'group_id' => $group->id,
    ]);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create(['abn' => '12345678901']);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-business-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'entityName' => 'Different Name',
            'abn' => '12345678901',
            'entityType' => Kinds\Business::company()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();
});

it('allows duplicate entity name without matching ABN or ACN', function () {
    Organisation::factory()->ownedByBrokerGroup()->create(['legal_name' => 'Duplicate Corp']);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-business-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'entityName' => 'Duplicate Corp',
            'entityType' => Kinds\Business::company()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();
});

it('allows an admin to associate an organisation owned by the application group', function () {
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

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($applicationGroup)
        ->create([
            'legal_name' => 'Admin Selected Org',
        ]);

    $this->actor = $this->resolveActor('admin');
    Passport::actingAs($this->actor);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-business-applicant', [
            'application' => $application->guid,
        ]),
        data: [
            'organisationType' => ApplicableEntityType::Organisation->value,
            'entityId' => (string) $organisation->id,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($application->loan->childParts->first()->child)
        ->organisation_id->toBe($organisation->id);
});

it('allows an admin to add a new business applicant on a different group application', function () {
    $applicationGroup = Group::factory()->create();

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
        uri: route('api.v2.applications.forms.entity-structure.add-business-applicant', [
            'application' => $application->guid,
        ]),
        data: [
            'entityName' => 'Admin Created Pty Ltd',
            'abn' => '11122233344',
            'entityType' => Kinds\Business::company()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($application->loan->childParts->first()->child)
        ->business_legal_name->toBe('Admin Created Pty Ltd');
});

it('requires entityName for CRM users when not using an existing entity', function () {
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
        uri: route('api.v2.applications.forms.entity-structure.add-business-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'entityType' => Kinds\Business::company()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields('entityName');
});

it('stores trust type when creating a trust applicant', function () {
    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-business-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'entityName' => 'Family Trust',
            'abn' => '12345678901',
            'entityType' => Kinds\Business::trust()->value,
            'trustType' => TrustType::UnitTrust->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($this->application->loan->childParts->first()->child)
        ->business_legal_name->toBe('Family Trust')
        ->trust_type->toBe(TrustType::UnitTrust);
});

it('does not store trust type when creating a non-trust applicant', function () {
    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-business-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'entityName' => 'Company Pty Ltd',
            'entityType' => Kinds\Business::company()->value,
            'trustType' => TrustType::DiscretionaryTrust->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($this->application->loan->childParts->first()->child)
        ->business_legal_name->toBe('Company Pty Ltd')
        ->trust_type->toBeNull();
});

it('does not require entityName for non-CRM users', function () {
    postJson(
        uri: route('api.v2.applications.forms.entity-structure.add-business-applicant', [
            'application' => $this->application->guid,
        ]),
        data: [
            'entityType' => Kinds\Business::company()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();
});
