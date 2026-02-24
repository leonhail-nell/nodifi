<?php

declare(strict_types=1);

use App\ApplicationForms\EntityStructure\Actions\AddPersonToEntityStructure;
use App\Calculators\Enums\CalculatorType;
use App\Crm\Individuals\Exceptions\UnacknowledgedDuplicateIndividualException;
use App\Enums\ApplicableEntityType;
use App\Enums\Platform;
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

it('uses an existing person when applicableEntityType is Person', function () {
    $this->application->people()->save(
        $person = Person::factory()->create([
            'first_name' => 'Existing',
            'last_name' => 'Person',
        ])
    );

    $part = $this->addPersonToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        firstName: 'Updated',
        lastName: 'Name',
        mobile: null,
        email: null,
        partKind: Kinds\Part::specialPurposeVehicle(),
        applicableEntityType: ApplicableEntityType::Person,
        entityId: (string) $person->id,
        purpose: '',
    );

    expect($part->child)
        ->id->toBe($person->id)
        ->first_name->toBe('Updated');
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
        firstName: 'FromIndividual',
        lastName: 'Person',
        mobile: null,
        email: null,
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
    ]);

    $this->application->people()->save(
        $person = Person::factory()->create()
    );

    $part = $this->addPersonToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        firstName: 'Existing',
        lastName: 'Person',
        mobile: null,
        email: null,
        partKind: Kinds\Part::specialPurposeVehicle(),
        applicableEntityType: ApplicableEntityType::Person,
        entityId: (string) $person->id,
        purpose: 'Test',
    );

    expect($part->child)
        ->id->toBe($person->id)
        ->individual_id->toBeNull();
});

it('throws validation error for duplicate individuals on CRM groups', function () {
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

    $this->addPersonToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        firstName: 'Duplicate',
        lastName: 'Person',
        mobile: null,
        email: null,
        partKind: Kinds\Part::specialPurposeVehicle(),
        purpose: 'Test',
    );
})->throws(UnacknowledgedDuplicateIndividualException::class);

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

    $part = $this->addPersonToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        firstName: 'Duplicate',
        lastName: 'Person',
        mobile: null,
        email: null,
        partKind: Kinds\Part::specialPurposeVehicle(),
        duplicateChecked: true,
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
        firstName: 'Already',
        lastName: 'Linked',
        mobile: null,
        email: null,
        partKind: Kinds\Part::specialPurposeVehicle(),
        applicableEntityType: ApplicableEntityType::Person,
        entityId: (string) $person->id,
        purpose: 'Test',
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
