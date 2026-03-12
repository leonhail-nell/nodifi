<?php

declare(strict_types=1);

use App\ApplicationForms\EntityStructure\Actions\AddPersonToEntityStructure;
use App\Calculators\Enums\CalculatorType;

use App\Enums\ApplicableEntityType;
use App\Enums\Platform;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');
    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);
    $this->addPersonToEntityStructure = app(AddPersonToEntityStructure::class);
});

it('creates a new person and attaches to loan as SPV', function () {
    $part = $this->addPersonToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        firstName: 'Jane',
        lastName: 'Doe',
        mobile: '0412345678',
        email: 'jane@example.com',
        partKind: Kinds\Part::specialPurposeVehicle(),
        purpose: 'Testing',
    );

    expect($part)
        ->kind_type->toBe(Kinds\Part::specialPurposeVehicle())
        ->metadata->purpose->toBe('Testing')
        ->and($part->child)
        ->first_name->toBe('Jane')
        ->last_name->toBe('Doe')
        ->mobile_phone->toBe('0412345678')
        ->email->toBe('jane@example.com');
});

it('creates a new person and attaches to loan as guarantor', function () {
    $part = $this->addPersonToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        firstName: 'John',
        lastName: 'Smith',
        mobile: '0498765432',
        email: 'john@example.com',
        partKind: Kinds\Part::guarantor(),
        purpose: 'Guarantor',
    );

    expect($part)
        ->kind_type->toBe(Kinds\Part::guarantor())
        ->metadata->purpose->toBe('Guarantor')
        ->and($part->child)
        ->first_name->toBe('John')
        ->last_name->toBe('Smith');
});

it('attaches person to a specific parent part', function () {
    $parentPart = AddApplicationPart::make($this->application)
        ->add($business = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    $part = $this->addPersonToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        firstName: 'Director',
        lastName: 'Person',
        mobile: null,
        email: null,
        partKind: Kinds\Part::director(),
        parent: $parentPart,
    );

    expect($part)
        ->kind_type->toBe(Kinds\Part::director())
        ->and($business->childParts)
        ->toHaveCount(1)
        ->and($business->childParts->first()->child)
        ->first_name->toBe('Director')
        ->last_name->toBe('Person');
});

it('uses an existing person and preserves its details when applicableEntityType is Person', function () {
    $this->application->people()->save(
        $person = Person::factory()->create([
            'first_name' => 'Existing',
            'last_name' => 'Person',
            'mobile_phone' => '0411111111',
            'email' => 'existing@example.com',
        ])
    );

    $part = $this->addPersonToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        firstName: 'Updated',
        lastName: 'Name',
        mobile: '0400000000',
        email: 'updated@example.com',
        partKind: Kinds\Part::specialPurposeVehicle(),
        applicableEntityType: ApplicableEntityType::Person,
        entityId: (string) $person->id,
        purpose: '',
    );

    expect($part->child)
        ->id->toBe($person->id)
        ->first_name->toBe('Existing')
        ->last_name->toBe('Person')
        ->mobile_phone->toBe('0411111111')
        ->email->toBe('existing@example.com');
});

it('does not set purpose metadata when purpose is null', function () {
    $part = $this->addPersonToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        firstName: 'Test',
        lastName: 'User',
        mobile: null,
        email: null,
        partKind: Kinds\Part::director(),
    );

    expect($part->metadata->purpose)->toBe('');
});

it('creates a financial scorecard for SPV entities', function () {
    $application = Application::factory()->withLoan()->commercialLending()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $part = $this->addPersonToEntityStructure->__invoke(
        application: $application,
        authenticatedUser: $this->actor,
        firstName: 'Scorecard',
        lastName: 'Person',
        mobile: '0412345678',
        email: 'sc@example.com',
        partKind: Kinds\Part::specialPurposeVehicle(),
        purpose: 'Test',
    );

    $person = $part->child;

    expect($person->calculators)
        ->toHaveCount(1)
        ->and($person->calculators->first())
        ->type->toBe(CalculatorType::FinancialScorecard);
});

it('does not create a financial scorecard for non-SPV entities', function () {
    $part = $this->addPersonToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        firstName: 'No',
        lastName: 'Scorecard',
        mobile: null,
        email: null,
        partKind: Kinds\Part::guarantor(),
        purpose: 'Guarantor',
    );

    expect($part->child->calculators)->toBeEmpty();
});

it('creates a person and linked individual for new contacts on CRM groups', function () {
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

    $part = $this->addPersonToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        firstName: 'New',
        lastName: 'Contact',
        mobile: '0411111111',
        email: 'new@example.com',
        partKind: Kinds\Part::specialPurposeVehicle(),
        purpose: 'Test',
    );

    $person = $part->child;
    $individual = Individual::find($person->individual_id);

    expect($person)
        ->first_name->toBe('New')
        ->individual_id->not->toBeNull()
        ->and($individual)
        ->first_name->toBe('New')
        ->last_name->toBe('Contact')
        ->owning_user_id->toBe($this->actor->id)
        ->owning_broker_group_id->toBe($this->actor->default_group_id);
});

it('associates an existing individual when applicableEntityType is Individual on CRM groups', function () {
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

    $part = $this->addPersonToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        partKind: Kinds\Part::guarantor(),
        applicableEntityType: ApplicableEntityType::Individual,
        entityId: (string) $individual->id,
        purpose: 'Guarantor',
    );

    expect($part->child)
        ->individual_id->toBe($individual->id);
});

it('does not create an individual when applicableEntityType is Person on CRM groups', function () {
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

    $this->application->people()->save(
        $person = Person::factory()->create()
    );

    $part = $this->addPersonToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        partKind: Kinds\Part::specialPurposeVehicle(),
        applicableEntityType: ApplicableEntityType::Person,
        entityId: (string) $person->id,
    );

    expect($part->child)
        ->id->toBe($person->id)
        ->individual_id->toBeNull();
});

it('allows duplicate individuals on CRM groups', function () {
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

    $part = $this->addPersonToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        firstName: 'Duplicate',
        lastName: 'Person',
        mobile: null,
        email: null,
        partKind: Kinds\Part::specialPurposeVehicle(),
        purpose: 'Test',
    );

    expect($part->child)
        ->first_name->toBe('Duplicate')
        ->individual_id->not->toBeNull();

    expect(Individual::where('owning_broker_group_id', $this->actor->default_group_id)->count())->toBe(2);
});

it('does not create a new individual when person already has one associated on CRM groups', function () {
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
            'first_name' => 'Already',
            'last_name' => 'Linked',
        ]);

    $this->application->people()->save(
        $person = Person::factory()->create([
            'first_name' => 'Already',
            'last_name' => 'Linked',
            'individual_id' => $individual->id,
        ])
    );

    $part = $this->addPersonToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        partKind: Kinds\Part::specialPurposeVehicle(),
        applicableEntityType: ApplicableEntityType::Person,
        entityId: (string) $person->id,
    );

    expect($part->child)
        ->id->toBe($person->id)
        ->individual_id->toBe($individual->id);

    expect(Individual::where('owning_broker_group_id', $this->actor->default_group_id)->count())->toBe(1);
});

it('does not create an individual for customer portal users even on CRM groups', function () {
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

    $part = $this->addPersonToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        firstName: 'Portal',
        lastName: 'Customer',
        mobile: '0412345678',
        email: 'portal@example.com',
        partKind: Kinds\Part::specialPurposeVehicle(),
        purpose: 'Test',
    );

    expect($part->child)
        ->first_name->toBe('Portal')
        ->last_name->toBe('Customer')
        ->individual_id->toBeNull();
});

it('does not check for duplicates for customer portal users on CRM groups', function () {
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

    Individual::factory()
        ->ownedByBrokerGroup($this->actor->defaultGroup)
        ->create([
            'first_name' => 'Duplicate',
            'last_name' => 'Person',
        ]);

    $part = $this->addPersonToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        firstName: 'Duplicate',
        lastName: 'Person',
        mobile: null,
        email: null,
        partKind: Kinds\Part::specialPurposeVehicle(),
        purpose: 'Test',
    );

    expect($part->child)
        ->first_name->toBe('Duplicate')
        ->last_name->toBe('Person')
        ->individual_id->toBeNull();
});

it('does not create a crm part if the created person does not have an individual', function () {
    // User does not use the standalone CRM, so an individual will not
    // be created.
    $user = User::factory()
        ->withDefaultGroup()
        ->create();

    $application = Application::factory()
        ->commercialEntity()
        ->create([
            'owner_user_id' => $user->id,
            'group_id' => $user->defaultGroup->id,
        ]);

    $primaryBusiness = $application->primaryBusiness();

    $part = app(AddPersonToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        firstName: 'Foo',
        lastName: 'Bar',
        partKind: Kinds\Part::director(),
        parent: $primaryBusiness->parentParts->first(),
    );

    expect($part->child)->individual_id->toBeNull();

    // Four from the factory and one for the addition to the role tree.
    expect(Part::count())->toBe(5);
});

it('does not create a crm part if the updated person does not have an individual', function () {
    $user = User::factory()
        ->newcrm()
        ->create([
            'platform' => Platform::Nodifi,
        ]);

    $application = Application::factory()
        ->commercialEntity()
        ->create([
            'owner_user_id' => $user->id,
            'group_id' => $user->defaultGroup->id,
        ]);

    $primaryBusiness = $application->primaryBusiness();

    $person = $application->people()->save(Person::factory()->create());

    $part = app(AddPersonToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        firstName: 'Foo',
        lastName: 'Bar',
        partKind: Kinds\Part::director(),
        parent: $primaryBusiness->parentParts->first(),

        applicableEntityType: ApplicableEntityType::Person,
        entityId: $person->id,
    );

    expect($part->child)->individual_id->toBeNull();

    // Four from the factory and one for the addition to the role tree.
    expect(Part::count())->toBe(5);
});

it('does not create a crm part if the parent is not in the crm', function () {
    $user = User::factory()
        ->newcrm()
        ->create([
            'platform' => Platform::Nodifi,
        ]);

    $application = Application::factory()
        ->commercialEntity()
        ->create([
            'owner_user_id' => $user->id,
            'group_id' => $user->defaultGroup->id,
        ]);

    $primaryBusiness = $application->primaryBusiness();

    $person = $application->people()->save(Person::factory()
        ->for(Individual::factory()->ownedByBrokerGroup($application->owner->defaultGroup))
        ->create()
    );

    app(AddPersonToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        firstName: 'Foo',
        lastName: 'Bar',
        partKind: Kinds\Part::director(),
        parent: $primaryBusiness->parentParts->first(),

        applicableEntityType: ApplicableEntityType::Person,
        entityId: $person->id,
    );

    // Four from the factory and one for the addition to the role tree.
    expect(Part::count())->toBe(5);
});

it('does not create a crm part if the part already exists', function () {
    $user = User::factory()
        ->newcrm()
        ->create([
            'platform' => Platform::Nodifi,
        ]);

    $application = Application::factory()
        ->commercialEntity()
        ->create([
            'owner_user_id' => $user->id,
            'group_id' => $user->defaultGroup->id,
        ]);

    $primaryBusiness = $application->primaryBusiness();

    $primaryBusiness->organisation()->associate(Organisation::factory()
        ->ownedByBrokerGroup($application->owner->defaultGroup)
        ->create()
    )->save();

    $person = $application->people()->save(Person::factory()
        ->for(Individual::factory()->ownedByBrokerGroup($application->owner->defaultGroup))
        ->create()
    );

    AddCrmPart::make($primaryBusiness->organisation->owningBrokerGroup)
        ->add($person->individual)
        ->to($primaryBusiness->organisation)
        ->as(Kinds\Part::director())
        ->save();

    app(AddPersonToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        firstName: 'Foo',
        lastName: 'Bar',
        partKind: Kinds\Part::director(),
        parent: $primaryBusiness->parentParts->first(),

        applicableEntityType: ApplicableEntityType::Person,
        entityId: $person->id,
    );

    // Four from the factory, one for the addition to the role tree, and one crm part.
    expect(Part::count())->toBe(6);
});

it('does not create a crm part when adding a root entity', function () {
    $user = User::factory()
        ->newcrm()
        ->create([
            'platform' => Platform::Nodifi,
        ]);

    $application = Application::factory()
        ->commercialEntity()
        ->create([
            'owner_user_id' => $user->id,
            'group_id' => $user->defaultGroup->id,
        ]);

    $person = $application->people()->save(Person::factory()
        ->for(Individual::factory()->ownedByBrokerGroup($application->owner->defaultGroup))
        ->create()
    );

    app(AddPersonToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        firstName: 'Foo',
        lastName: 'Bar',
        partKind: Kinds\Part::specialPurposeVehicle(),

        applicableEntityType: ApplicableEntityType::Person,
        entityId: $person->id,
    );

    // Four from the factory and one for the addition to the role tree.
    expect(Part::count())->toBe(5);
});

it('creates a crm part when the individual is given', function () {
    $user = User::factory()
        ->newcrm()
        ->create([
            'platform' => Platform::Nodifi,
        ]);

    $application = Application::factory()
        ->commercialEntity()
        ->create([
            'owner_user_id' => $user->id,
            'group_id' => $user->defaultGroup->id,
        ]);

    $primaryBusiness = $application->primaryBusiness();

    $primaryBusiness->organisation()->associate(Organisation::factory()
        ->ownedByBrokerGroup($application->owner->defaultGroup)
        ->create()
    )->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($application->owner->defaultGroup)
        ->create();

    app(AddPersonToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        firstName: 'Foo',
        lastName: 'Bar',
        partKind: Kinds\Part::director(),
        parent: $primaryBusiness->parentParts->first(),

        applicableEntityType: ApplicableEntityType::Individual,
        entityId: $individual->id,
    );

    // Four from the factory, one for the addition to the role tree, and one crm part.
    expect(Part::count())->toBe(6);

    expect(Part::query()
        ->where('parent_partable_id', $primaryBusiness->organisation->id)
        ->where('parent_partable_type', $primaryBusiness->organisation->getMorphClass())
        ->where('child_partable_id', $individual->id)
        ->where('child_partable_type', $individual->getMorphClass())
        ->where('kind_id', Kinds\Part::director()->value)
        ->exists()
    )->toBeTrue();
});

it('creates a crm part when the individual and person is created', function () {
    $user = User::factory()
        ->newcrm()
        ->create([
            'platform' => Platform::Nodifi,
        ]);

    $application = Application::factory()
        ->commercialEntity()
        ->create([
            'owner_user_id' => $user->id,
            'group_id' => $user->defaultGroup->id,
        ]);

    $primaryBusiness = $application->primaryBusiness();

    $primaryBusiness->organisation()->associate(Organisation::factory()
        ->ownedByBrokerGroup($application->owner->defaultGroup)
        ->create()
    )->save();

    $part = app(AddPersonToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        firstName: 'Foo',
        lastName: 'Bar',
        partKind: Kinds\Part::director(),
        parent: $primaryBusiness->parentParts->first(),
    );

    // Four from the factory, one for the addition to the role tree, and one crm part.
    expect(Part::count())->toBe(6);

    expect(Part::query()
        ->where('parent_partable_id', $primaryBusiness->organisation->id)
        ->where('parent_partable_type', $primaryBusiness->organisation->getMorphClass())
        ->where('child_partable_id', $part->child->individual->id)
        ->where('child_partable_type', $part->child->individual->getMorphClass())
        ->where('kind_id', Kinds\Part::director()->value)
        ->exists()
    )->toBeTrue();
});

it('does not create a crm part for an existing person', function () {
    $user = User::factory()
        ->newcrm()
        ->create([
            'platform' => Platform::Nodifi,
        ]);

    $application = Application::factory()
        ->commercialEntity()
        ->create([
            'owner_user_id' => $user->id,
            'group_id' => $user->defaultGroup->id,
        ]);

    $primaryBusiness = $application->primaryBusiness();

    $primaryBusiness->organisation()->associate(Organisation::factory()
        ->ownedByBrokerGroup($application->owner->defaultGroup)
        ->create()
    )->save();

    $person = Person::factory()->create([
        'application_id' => $application->id,
    ]);

    app(AddPersonToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        firstName: 'Foo',
        lastName: 'Bar',
        partKind: Kinds\Part::director(),
        parent: $primaryBusiness->parentParts->first(),

        applicableEntityType: ApplicableEntityType::Person,
        entityId: $person->id,
    );

    // Four from the factory, one for the addition to the role tree, and one crm part.
    expect(Part::count())->toBe(5);
});

it('creates a crm part when the individual is not given but already on the person', function () {
    $user = User::factory()
        ->newcrm()
        ->create([
            'platform' => Platform::Nodifi,
        ]);

    $application = Application::factory()
        ->commercialEntity()
        ->create([
            'owner_user_id' => $user->id,
            'group_id' => $user->defaultGroup->id,
        ]);

    $primaryBusiness = $application->primaryBusiness();

    $primaryBusiness->organisation()->associate(Organisation::factory()
        ->ownedByBrokerGroup($application->owner->defaultGroup)
        ->create()
    )->save();

    $person = Person::factory()
        ->for(Individual::factory()->ownedByBrokerGroup($user->defaultGroup))
        ->create([
            'application_id' => $application->id,
        ]);

    $part = app(AddPersonToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        firstName: 'Foo',
        lastName: 'Bar',
        partKind: Kinds\Part::director(),
        parent: $primaryBusiness->parentParts->first(),

        applicableEntityType: ApplicableEntityType::Person,
        entityId: $person->id,
    );

    // Four from the factory, one for the addition to the role tree, and one crm part.
    expect(Part::count())->toBe(6);

    expect(Part::query()
        ->where('parent_partable_id', $primaryBusiness->organisation->id)
        ->where('parent_partable_type', $primaryBusiness->organisation->getMorphClass())
        ->where('child_partable_id', $part->child->individual->id)
        ->where('child_partable_type', $part->child->individual->getMorphClass())
        ->where('kind_id', Kinds\Part::director()->value)
        ->exists()
    )->toBeTrue();
});
