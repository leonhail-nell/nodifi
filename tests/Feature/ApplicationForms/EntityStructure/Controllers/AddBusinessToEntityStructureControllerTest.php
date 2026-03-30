<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\EntityStructure\Controllers;

use App\Enums\ApplicableEntityType;
use App\Enums\Platform;
use App\Enums\TrustType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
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
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $notYourApplication->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'entityName' => 'Test Business',
            'entityType' => Kinds\Business::company()->value,
            'partKindId' => Kinds\Part::director()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertForbidden();
});

it('adds a new business to a parent part', function () {
    $applicantPart = AddApplicationPart::make($this->application)
        ->add($applicant = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'entityName' => 'Subsidiary Pty Ltd',
            'abn' => '12345678901',
            'acn' => '123456789',
            'entityType' => Kinds\Business::company()->value,
            'partKindId' => Kinds\Part::director()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($applicant->childParts)->toHaveCount(1)
        ->and($applicant->childParts->first())
        ->kind_type->toBe(Kinds\Part::director())
        ->and($applicant->childParts->first()->child)
        ->business_legal_name->toBe('Subsidiary Pty Ltd')
        ->abn_number->toBe('12345678901')
        ->acn_number->toBe('123456789');
});

it('adds an existing business to a parent part', function () {
    $applicantPart = AddApplicationPart::make($this->application)
        ->add($applicant = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    $this->application->businesses()->save(
        $business = Business::factory()->create([
            'kind_id' => (string) Kinds\Business::company(),
            'business_legal_name' => 'Existing Business',
        ])
    );

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'organisationType' => ApplicableEntityType::Business->value,
            'entityId' => (string) $business->id,
            'partKindId' => Kinds\Part::trustee()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($applicant->childParts)->toHaveCount(1)
        ->and($applicant->childParts->first()->child)
        ->id->toBe($business->id)
        ->business_legal_name->toBe('Existing Business');
});

it('fails with validation errors for missing partKindId', function () {
    $applicantPart = AddApplicationPart::make($this->application)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'entityName' => 'Test Business',
            'entityType' => Kinds\Business::company()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields('partKindId');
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

    $applicantPart = AddApplicationPart::make($this->application)
        ->add($applicant = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'entityName' => 'New CRM Business',
            'abn' => '99988877766',
            'acn' => '999888777',
            'entityType' => Kinds\Business::company()->value,
            'partKindId' => Kinds\Part::director()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    $business = $applicant->childParts->first()->child;
    $organisation = Organisation::find($business->organisation_id);

    expect($business)
        ->business_legal_name->toBe('New CRM Business')
        ->organisation_id->not->toBeNull()
        ->and($organisation)
        ->legal_name->toBe('New CRM Business')
        ->abn->toBe('99988877766')
        ->acn->toBe('999888777');
});

it('associates existing organisation on CRM groups', function () {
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

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->actor->defaultGroup)
        ->create([
            'legal_name' => 'Existing Org',
        ]);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'organisationType' => ApplicableEntityType::Organisation->value,
            'entityId' => (string) $organisation->id,
            'partKindId' => Kinds\Part::director()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    $business = $this->application->refresh()->businesses->last();

    expect($business)
        ->organisation_id->toBe($organisation->id);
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

    $applicantPart = AddApplicationPart::make($this->application)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create(['abn' => '12345678901']);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'entityName' => 'Different Name',
            'abn' => '12345678901',
            'entityType' => Kinds\Business::company()->value,
            'partKindId' => Kinds\Part::director()->value,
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

    $applicantPart = AddApplicationPart::make($this->application)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create(['abn' => '12345678901']);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'entityName' => 'Different Name',
            'abn' => '12345678901',
            'entityType' => Kinds\Business::company()->value,
            'partKindId' => Kinds\Part::director()->value,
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

    $applicantPart = AddApplicationPart::make($this->application)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create(['abn' => '12345678901']);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'entityName' => 'Different Name',
            'abn' => '12345678901',
            'entityType' => Kinds\Business::company()->value,
            'partKindId' => Kinds\Part::director()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();
});

it('allows duplicate entity name without matching ABN or ACN', function () {
    Organisation::factory()
        ->ownedByBrokerGroup($this->actor->defaultGroup)
        ->create(['legal_name' => 'Duplicate Corp']);

    $applicantPart = AddApplicationPart::make($this->application)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'entityName' => 'Duplicate Corp',
            'entityType' => Kinds\Business::company()->value,
            'partKindId' => Kinds\Part::director()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();
});

it('does not create organisation when using existing business on CRM groups', function () {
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

    $this->application->businesses()->save(
        $business = Business::factory()->create([
            'kind_id' => (string) Kinds\Business::company(),
        ])
    );

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'organisationType' => ApplicableEntityType::Business->value,
            'entityId' => (string) $business->id,
            'partKindId' => Kinds\Part::trustee()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($applicant->childParts->first()->child)
        ->id->toBe($business->id)
        ->organisation_id->toBeNull();
});

it('rejects a business from a different application', function () {
    $applicantPart = AddApplicationPart::make($this->application)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    $otherApplication = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $otherApplication->businesses()->save(
        $business = Business::factory()->create()
    );

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'organisationType' => ApplicableEntityType::Business->value,
            'entityId' => (string) $business->id,
            'partKindId' => Kinds\Part::director()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields('entityId');
});

it('rejects organisation type for non-CRM groups', function () {
    $applicantPart = AddApplicationPart::make($this->application)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'organisationType' => ApplicableEntityType::Organisation->value,
            'entityId' => '1',
            'partKindId' => Kinds\Part::director()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields('entityId', 'organisationType');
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

    $applicantPart = AddApplicationPart::make($application)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($applicationGroup)
        ->create([
            'legal_name' => 'Admin Selected Org',
        ]);

    $this->actor = $this->resolveActor('admin');
    Passport::actingAs($this->actor);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'organisationType' => ApplicableEntityType::Organisation->value,
            'entityId' => (string) $organisation->id,
            'partKindId' => Kinds\Part::director()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    $business = $application->refresh()->businesses->last();

    expect($business)
        ->organisation_id->toBe($organisation->id);
});

it('allows an admin to add a new business on a different group application', function () {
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

    $applicantPart = AddApplicationPart::make($application)
        ->add($applicant = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    $this->actor = $this->resolveActor('admin');
    Passport::actingAs($this->actor);

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'entityName' => 'Admin Created Pty Ltd',
            'abn' => '11122233344',
            'entityType' => Kinds\Business::company()->value,
            'partKindId' => Kinds\Part::director()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($applicant->childParts)->toHaveCount(1)
        ->and($applicant->childParts->first()->child)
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

    $applicantPart = AddApplicationPart::make($this->application)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'entityType' => Kinds\Business::company()->value,
            'partKindId' => Kinds\Part::director()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields('entityName');
});

it('stores trust type when creating a trust entity', function () {
    $applicantPart = AddApplicationPart::make($this->application)
        ->add($applicant = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'entityName' => 'Family Trust',
            'abn' => '12345678901',
            'entityType' => Kinds\Business::trust()->value,
            'trustType' => TrustType::DiscretionaryTrust->value,
            'partKindId' => Kinds\Part::trustee()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($applicant->childParts->first()->child)
        ->business_legal_name->toBe('Family Trust')
        ->trust_type->toBe(TrustType::DiscretionaryTrust);
});

it('does not store trust type when creating a non-trust entity', function () {
    $applicantPart = AddApplicationPart::make($this->application)
        ->add($applicant = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'entityName' => 'Company Pty Ltd',
            'entityType' => Kinds\Business::company()->value,
            'trustType' => TrustType::UnitTrust->value,
            'partKindId' => Kinds\Part::director()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();

    expect($applicant->childParts->first()->child)
        ->business_legal_name->toBe('Company Pty Ltd')
        ->trust_type->toBeNull();
});

it('does not require entityName for non-CRM users', function () {
    $applicantPart = AddApplicationPart::make($this->application)
        ->add($applicant = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.entity-structure.nodes.add-business', [
            'application' => $this->application->guid,
            'part' => $applicantPart->id,
        ]),
        data: [
            'entityType' => Kinds\Business::company()->value,
            'partKindId' => Kinds\Part::director()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertCreated();
});
