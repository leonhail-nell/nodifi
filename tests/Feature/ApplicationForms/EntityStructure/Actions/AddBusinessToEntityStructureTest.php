<?php

declare(strict_types=1);

use App\ApplicationForms\EntityStructure\Actions\AddBusinessToEntityStructure;
use App\Calculators\Enums\CalculatorType;
use App\Crm\Organisations\Exceptions\UnacknowledgedDuplicateOrganisationException;
use App\Enums\ApplicableEntityType;
use App\Enums\Platform;
use App\Enums\TrustType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Part;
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
    $this->addBusinessToEntityStructure = app(AddBusinessToEntityStructure::class);
});

it('creates a new business and attaches to loan as SPV', function () {
    $part = $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        entityName: 'Test Company Pty Ltd',
        abn: '12345678901',
        acn: '123456789',
        entityType: Kinds\Business::company(),
        partKind: Kinds\Part::specialPurposeVehicle(),
        purpose: 'Testing',
    );

    expect($part)
        ->kind_type->toBe(Kinds\Part::specialPurposeVehicle())
        ->metadata->purpose->toBe('Testing')
        ->and($part->child)
        ->business_legal_name->toBe('Test Company Pty Ltd')
        ->abn_number->toBe('12345678901')
        ->acn_number->toBe('123456789');
});

it('creates a new business and attaches to loan as guarantor', function () {
    $part = $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        entityName: 'Guarantor Corp',
        abn: null,
        acn: null,
        entityType: Kinds\Business::company(),
        partKind: Kinds\Part::guarantor(),
        purpose: 'Guarantor',
    );

    expect($part)
        ->kind_type->toBe(Kinds\Part::guarantor())
        ->metadata->purpose->toBe('Guarantor')
        ->and($part->child)
        ->business_legal_name->toBe('Guarantor Corp');
});

it('attaches business to a specific parent part', function () {
    $parentPart = AddApplicationPart::make($this->application)
        ->add($parentBusiness = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    $part = $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        entityName: 'Subsidiary Pty Ltd',
        abn: null,
        acn: null,
        entityType: Kinds\Business::company(),
        partKind: Kinds\Part::director(),
        parent: $parentPart,
    );

    expect($part)
        ->kind_type->toBe(Kinds\Part::director())
        ->and($parentBusiness->childParts)
        ->toHaveCount(1)
        ->and($parentBusiness->childParts->first()->child)
        ->business_legal_name->toBe('Subsidiary Pty Ltd');
});

it('uses an existing business and preserves its details when applicableEntityType is Business', function () {
    $this->application->businesses()->save(
        $business = Business::factory()->create([
            'business_legal_name' => 'Existing Business',
            'abn_number' => '99988877766',
            'acn_number' => '999888777',
        ])
    );

    $part = $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        partKind: Kinds\Part::specialPurposeVehicle(),
        entityName: 'Updated Name',
        abn: null,
        acn: null,
        entityType: Kinds\Business::company(),
        applicableEntityType: ApplicableEntityType::Business,
        entityId: (string) $business->id,
    );

    expect($part->child)
        ->id->toBe($business->id)
        ->business_legal_name->toBe('Existing Business')
        ->abn_number->toBe('99988877766')
        ->acn_number->toBe('999888777');
});

it('does not set purpose metadata when purpose is null', function () {
    $part = $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        entityName: 'No Purpose Ltd',
        abn: null,
        acn: null,
        entityType: Kinds\Business::company(),
        partKind: Kinds\Part::director(),
    );

    expect($part->metadata->purpose)->toBe('');
});

it('creates a financial scorecard for all businesses', function () {
    $application = Application::factory()->withLoan()->commercialLending()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $part = $this->addBusinessToEntityStructure->__invoke(
        application: $application,
        authenticatedUser: $this->actor,
        entityName: 'Scorecard Business',
        abn: '12345678901',
        acn: null,
        entityType: Kinds\Business::company(),
        partKind: Kinds\Part::specialPurposeVehicle(),
        purpose: 'Test',
    );

    $business = $part->child;

    expect($business->calculators)
        ->toHaveCount(1)
        ->and($business->calculators->first())
        ->type->toBe(CalculatorType::FinancialScorecard);
});

it('creates a financial scorecard for guarantors too', function () {
    $application = Application::factory()->withLoan()->commercialLending()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $part = $this->addBusinessToEntityStructure->__invoke(
        application: $application,
        authenticatedUser: $this->actor,
        entityName: 'Guarantor Business',
        abn: null,
        acn: null,
        entityType: Kinds\Business::company(),
        partKind: Kinds\Part::guarantor(),
        purpose: 'Guarantor',
    );

    expect($part->child->calculators)
        ->toHaveCount(1)
        ->and($part->child->calculators->first())
        ->type->toBe(CalculatorType::FinancialScorecard);
});

it('creates a business and linked organisation on CRM groups', function () {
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

    $part = $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        entityName: 'New CRM Business',
        abn: '99988877766',
        acn: '999888777',
        entityType: Kinds\Business::company(),
        partKind: Kinds\Part::specialPurposeVehicle(),
        purpose: 'Test',
    );

    $business = $part->child;
    $organisation = Organisation::find($business->organisation_id);

    expect($business)
        ->business_legal_name->toBe('New CRM Business')
        ->organisation_id->not->toBeNull()
        ->and($organisation)
        ->legal_name->toBe('New CRM Business')
        ->abn->toBe('99988877766')
        ->acn->toBe('999888777')
        ->owning_user_id->toBe($this->actor->id)
        ->owning_broker_group_id->toBe($this->actor->default_group_id);
});

it('associates an existing organisation when applicableEntityType is Organisation on CRM groups', function () {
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

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->actor->defaultGroup)
        ->create([
            'legal_name' => 'Existing Org',
        ]);

    $part = $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        partKind: Kinds\Part::guarantor(),
        applicableEntityType: ApplicableEntityType::Organisation,
        entityId: (string) $organisation->id,
        purpose: 'Guarantor',
    );

    expect($part->child)
        ->organisation_id->toBe($organisation->id);
});

it('does not create an organisation when business already has one associated on CRM groups', function () {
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

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->actor->defaultGroup)
        ->create([
            'legal_name' => 'Existing Org',
        ]);

    $this->application->businesses()->save(
        $business = Business::factory()->create([
            'organisation_id' => $organisation->id,
        ])
    );

    $part = $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        partKind: Kinds\Part::specialPurposeVehicle(),
        applicableEntityType: ApplicableEntityType::Business,
        entityId: (string) $business->id,
    );

    expect($part->child)
        ->id->toBe($business->id)
        ->organisation_id->toBe($organisation->id)
        ->and(Organisation::where('owning_broker_group_id', $this->actor->default_group_id)->count())->toBe(1);
});

it('does not create an organisation when applicableEntityType is Business on CRM groups', function () {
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

    $this->application->businesses()->save(
        $business = Business::factory()->create()
    );

    $part = $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        partKind: Kinds\Part::specialPurposeVehicle(),
        applicableEntityType: ApplicableEntityType::Business,
        entityId: (string) $business->id,
    );

    expect($part->child)
        ->id->toBe($business->id)
        ->organisation_id->toBeNull();
});

it('throws for duplicate ABN on CRM groups', function () {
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
        ->ownedByBrokerGroup($this->actor->defaultGroup)
        ->create([
            'abn' => '99988877766',
        ]);

    $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        entityName: 'New Business',
        abn: '99988877766',
        acn: null,
        entityType: Kinds\Business::company(),
        partKind: Kinds\Part::specialPurposeVehicle(),
        purpose: 'Test',
    );
})->throws(UnacknowledgedDuplicateOrganisationException::class);

it('throws for duplicate ACN on CRM groups', function () {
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
        ->ownedByBrokerGroup($this->actor->defaultGroup)
        ->create([
            'acn' => '999888777',
        ]);

    $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        entityName: 'New Business',
        abn: null,
        acn: '999888777',
        entityType: Kinds\Business::company(),
        partKind: Kinds\Part::specialPurposeVehicle(),
        purpose: 'Test',
    );
})->throws(UnacknowledgedDuplicateOrganisationException::class);

it('allows name-only duplicate organisations on CRM groups', function () {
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
        ->ownedByBrokerGroup($this->actor->defaultGroup)
        ->create([
            'legal_name' => 'Duplicate Corp',
        ]);

    $part = $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        entityName: 'Duplicate Corp',
        abn: null,
        acn: null,
        entityType: Kinds\Business::company(),
        partKind: Kinds\Part::specialPurposeVehicle(),
        purpose: 'Test',
    );

    expect($part->child)
        ->business_legal_name->toBe('Duplicate Corp')
        ->organisation_id->not->toBeNull();

    expect(Organisation::where('owning_broker_group_id', $this->actor->default_group_id)->count())->toBe(2);
});

it('throws for duplicate ABN and ACN on CRM groups', function () {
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
        ->ownedByBrokerGroup($this->actor->defaultGroup)
        ->create([
            'abn' => '99988877766',
            'acn' => '999888777',
        ]);

    $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        entityName: 'New Business',
        abn: '99988877766',
        acn: '999888777',
        entityType: Kinds\Business::company(),
        partKind: Kinds\Part::specialPurposeVehicle(),
        purpose: 'Test',
    );
})->throws(UnacknowledgedDuplicateOrganisationException::class);

it('does not create an organisation for customer portal users on CRM groups', function () {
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

    $part = $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        entityName: 'Portal Business',
        abn: '12345678901',
        acn: null,
        entityType: Kinds\Business::company(),
        partKind: Kinds\Part::specialPurposeVehicle(),
        purpose: 'Test',
    );

    expect($part->child)
        ->business_legal_name->toBe('Portal Business')
        ->organisation_id->toBeNull();
});

it('stores trust type on business when entity type is trust', function () {
    $part = $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        entityName: 'Family Trust',
        abn: '12345678901',
        acn: null,
        entityType: Kinds\Business::trust(),
        partKind: Kinds\Part::specialPurposeVehicle(),
        trustType: TrustType::DiscretionaryTrust,
    );

    expect($part->child)
        ->business_legal_name->toBe('Family Trust')
        ->trust_type->toBe(TrustType::DiscretionaryTrust);
});

it('does not store trust type on business when entity type is not trust', function () {
    $part = $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        entityName: 'Company Pty Ltd',
        abn: '12345678901',
        acn: '123456789',
        entityType: Kinds\Business::company(),
        partKind: Kinds\Part::specialPurposeVehicle(),
        trustType: TrustType::UnitTrust,
    );

    expect($part->child)
        ->business_legal_name->toBe('Company Pty Ltd')
        ->trust_type->toBeNull();
});

it('stores trust type on linked organisation for CRM groups', function () {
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

    $part = $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        entityName: 'CRM Trust',
        abn: '11122233344',
        acn: null,
        entityType: Kinds\Business::trust(),
        partKind: Kinds\Part::specialPurposeVehicle(),
        trustType: TrustType::UnitTrust,
        purpose: 'Test',
    );

    $business = $part->child;
    $organisation = Organisation::find($business->organisation_id);

    expect($business)
        ->trust_type->toBe(TrustType::UnitTrust)
        ->and($organisation)
        ->trust_type->toBe(TrustType::UnitTrust);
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

    Organisation::factory()
        ->ownedByBrokerGroup($this->actor->defaultGroup)
        ->create([
            'abn' => '99988877766',
        ]);

    $part = $this->addBusinessToEntityStructure->__invoke(
        application: $this->application,
        authenticatedUser: $this->actor,
        entityName: 'Portal Business',
        abn: '99988877766',
        acn: null,
        entityType: Kinds\Business::company(),
        partKind: Kinds\Part::specialPurposeVehicle(),
        purpose: 'Test',
    );

    expect($part->child)
        ->business_legal_name->toBe('Portal Business')
        ->organisation_id->toBeNull();
});

it('does not create a crm part if the created business does not have an organisation', function () {
    // User does not use the standalone CRM, so an organisation will not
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

    $part = app(AddBusinessToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        entityName: 'Foo Corp',
        partKind: Kinds\Part::director(),
        parent: $primaryBusiness->parentParts->first(),
    );

    expect($part->child)->organisation_id->toBeNull();

    // Four from the factory and one for the addition to the role tree.
    expect(Part::count())->toBe(5);
});

it('does not create a crm part if the updated business does not have an organisation', function () {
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

    $business = $application->businesses()->save(Business::factory()->create());

    $part = app(AddBusinessToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        partKind: Kinds\Part::director(),
        parent: $primaryBusiness->parentParts->first(),

        applicableEntityType: ApplicableEntityType::Business,
        entityId: (string) $business->id,
    );

    expect($part->child)->organisation_id->toBeNull();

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

    app(AddBusinessToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        entityName: 'Foo Corp',
        partKind: Kinds\Part::director(),
        parent: $primaryBusiness->parentParts->first(),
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

    $business = $application->businesses()->save(Business::factory()
        ->for(Organisation::factory()->ownedByBrokerGroup($application->owner->defaultGroup))
        ->create()
    );

    AddCrmPart::make($primaryBusiness->organisation->owningBrokerGroup)
        ->add($business->organisation)
        ->to($primaryBusiness->organisation)
        ->as(Kinds\Part::director())
        ->save();

    app(AddBusinessToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        partKind: Kinds\Part::director(),
        parent: $primaryBusiness->parentParts->first(),

        applicableEntityType: ApplicableEntityType::Business,
        entityId: (string) $business->id,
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

    app(AddBusinessToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        entityName: 'Foo Corp',
        partKind: Kinds\Part::specialPurposeVehicle(),
    );

    // Four from the factory and one for the addition to the role tree.
    expect(Part::count())->toBe(5);
});

it('creates a crm part when the organisation is given', function () {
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

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($application->owner->defaultGroup)
        ->create();

    app(AddBusinessToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        partKind: Kinds\Part::director(),
        parent: $primaryBusiness->parentParts->first(),

        applicableEntityType: ApplicableEntityType::Organisation,
        entityId: (string) $organisation->id,
    );

    // Four from the factory, one for the addition to the role tree, and one crm part.
    expect(Part::count())->toBe(6);

    expect(Part::query()
        ->where('parent_partable_id', $primaryBusiness->organisation->id)
        ->where('parent_partable_type', $primaryBusiness->organisation->getMorphClass())
        ->where('child_partable_id', $organisation->id)
        ->where('child_partable_type', $organisation->getMorphClass())
        ->where('kind_id', Kinds\Part::director()->value)
        ->exists()
    )->toBeTrue();
});

it('creates a crm part when the business and organisation is created', function () {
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

    $part = app(AddBusinessToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        entityName: 'Foo Corp',
        partKind: Kinds\Part::director(),
        parent: $primaryBusiness->parentParts->first(),
    );

    // Four from the factory, one for the addition to the role tree, and one crm part.
    expect(Part::count())->toBe(6);

    expect(Part::query()
        ->where('parent_partable_id', $primaryBusiness->organisation->id)
        ->where('parent_partable_type', $primaryBusiness->organisation->getMorphClass())
        ->where('child_partable_id', $part->child->organisation->id)
        ->where('child_partable_type', $part->child->organisation->getMorphClass())
        ->where('kind_id', Kinds\Part::director()->value)
        ->exists()
    )->toBeTrue();
});

it('does not create a crm part for an existing business', function () {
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

    $business = Business::factory()->create([
        'application_id' => $application->id,
    ]);

    app(AddBusinessToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        partKind: Kinds\Part::director(),
        parent: $primaryBusiness->parentParts->first(),

        applicableEntityType: ApplicableEntityType::Business,
        entityId: (string) $business->id,
    );

    // Four from the factory and one for the addition to the role tree.
    expect(Part::count())->toBe(5);
});

it('creates a crm part when the organisation is not given but already on the business', function () {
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

    $business = Business::factory()
        ->for(Organisation::factory()->ownedByBrokerGroup($user->defaultGroup))
        ->create([
            'application_id' => $application->id,
        ]);

    $part = app(AddBusinessToEntityStructure::class)->__invoke(
        application: $application,
        authenticatedUser: $application->owner,
        partKind: Kinds\Part::director(),
        parent: $primaryBusiness->parentParts->first(),

        applicableEntityType: ApplicableEntityType::Business,
        entityId: (string) $business->id,
    );

    // Four from the factory, one for the addition to the role tree, and one crm part.
    expect(Part::count())->toBe(6);

    expect(Part::query()
        ->where('parent_partable_id', $primaryBusiness->organisation->id)
        ->where('parent_partable_type', $primaryBusiness->organisation->getMorphClass())
        ->where('child_partable_id', $part->child->organisation->id)
        ->where('child_partable_type', $part->child->organisation->getMorphClass())
        ->where('kind_id', Kinds\Part::director()->value)
        ->exists()
    )->toBeTrue();
});
