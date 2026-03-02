<?php

declare(strict_types=1);

use App\ApplicationForms\Actions\GetAvailableContacts;
use App\Enums\ApplicableEntityType;
use App\Enums\Crm;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Support\Collection;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
        'group_id' => $this->actor->default_group_id,
    ]);

    $this->action = app(GetAvailableContacts::class);
});

it('returns all people on the application including those with roles', function () {
    Person::factory()->for($this->application)->create([
        'first_name' => 'John',
        'last_name' => 'Doe',
        'middle_name' => 'William',
        'email' => 'john.doe@example.com',
        'mobile_phone' => '0412345678',
    ]);

    AddApplicationPart::make($this->application)
        ->add(Person::factory()->for($this->application)->create([
            'first_name' => 'My',
            'last_name' => 'Applicant',
            'middle_name' => 'Dude',
            'email' => 'my.applicant@example.com',
            'mobile_phone' => '0412345679',
        ]))
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
    );

    expect($result)
        ->toBeInstanceOf(Collection::class)
        ->toHaveCount(2)
        ->sequence(
            fn ($item) => $item
                ->toBeInstanceOf(Person::class)
                ->first_name->toBe('John')
                ->last_name->toBe('Doe')
                ->middle_name->toBe('William')
                ->email->toBe('john.doe@example.com')
                ->mobile_phone->toBe('0412345678'),
            fn ($item) => $item
                ->toBeInstanceOf(Person::class)
                ->first_name->toBe('My')
                ->last_name->toBe('Applicant'),
        );
});

it('returns individuals for newcrm groups when filters are set', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'middle_name' => 'Marie',
            'email' => 'jane.smith@example.com',
        ]);

    $result = $this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        firstName: 'Jane',
    );

    expect($result)
        ->toBeInstanceOf(Collection::class)
        ->toHaveCount(1)
        ->and($result->first())
        ->toBeInstanceOf(stdClass::class)
        ->contact_type->toBe(ApplicableEntityType::Individual->value)
        ->first_name->toBe('Jane')
        ->last_name->toBe('Smith');
});

it('does not return individuals for non-newcrm groups', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::MyCRM])->save();

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    expect($this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
    ))->toHaveCount(0);
});

it('combines orphaned people and individuals for newcrm groups when filters are set', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Person::factory()->for($this->application)->create([
        'first_name' => 'John',
        'last_name' => 'Doe',
    ]);

    AddApplicationPart::make($this->application)
        ->add(Person::factory()->for($this->application)->create([
            'first_name' => 'My',
            'last_name' => 'Applicant',
            'middle_name' => 'Dude',
            'email' => 'my.applicant@example.com',
            'mobile_phone' => '0412345679',
        ]))
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
        ]);

    $result = $this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        firstName: 'J',
    );

    expect($result)
        ->toHaveCount(2)
        ->sequence(
            fn ($item) => $item->contact_type->toBe(ApplicableEntityType::Person->value)
                ->first_name->toBe('John')
                ->last_name->toBe('Doe'),
            fn ($item) => $item->contact_type->toBe(ApplicableEntityType::Individual->value)
                ->first_name->toBe('Jane')
                ->last_name->toBe('Smith'),
        );
});

it('orders by contact type first then by name', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Person::factory()->for($this->application)->create([
        'first_name' => 'Charlie',
        'last_name' => 'Brown',
        'email' => 'test-charlie@example.com',
    ]);

    Person::factory()->for($this->application)->create([
        'first_name' => 'Alice',
        'last_name' => 'Walker',
        'email' => 'test-alice@example.com',
    ]);

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Bob',
            'last_name' => 'Smith',
            'email' => 'test-bob@example.com',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'David',
            'last_name' => 'Jones',
            'email' => 'test-david@example.com',
        ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        email: 'test-',
    );

    expect($result)
        ->toHaveCount(4)
        ->sequence(
            fn ($item) => $item->contact_type->toBe(ApplicableEntityType::Person->value)->first_name->toBe('Alice'),
            fn ($item) => $item->contact_type->toBe(ApplicableEntityType::Person->value)->first_name->toBe('Charlie'),
            fn ($item) => $item->contact_type->toBe(ApplicableEntityType::Individual->value)->first_name->toBe('Bob'),
            fn ($item) => $item->contact_type->toBe(ApplicableEntityType::Individual->value)->first_name->toBe('David'),
        );
});

it('filters by firstName', function () {
    Person::factory()->for($this->application)->create([
        'first_name' => 'John',
        'last_name' => 'Doe',
    ]);

    Person::factory()->for($this->application)->create([
        'first_name' => 'Jane',
        'last_name' => 'Smith',
    ]);

    $result = $this->action->__invoke(
        application: $this->application,
        brokerGroup: $this->actor->defaultGroup,
        firstName: 'john',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->first_name->toBe('John');
});

it('filters by lastName', function () {
    Person::factory()->for($this->application)->create([
        'first_name' => 'John',
        'last_name' => 'Doe',
    ]);

    Person::factory()->for($this->application)->create([
        'first_name' => 'Jane',
        'last_name' => 'Smith',
    ]);

    $result = $this->action->__invoke(
        application: $this->application,
        brokerGroup: $this->actor->defaultGroup,
        lastName: 'doe',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->last_name->toBe('Doe');
});

it('filters by email', function () {
    Person::factory()->for($this->application)->create([
        'first_name' => 'John',
        'email' => 'john@example.com',
    ]);

    Person::factory()->for($this->application)->create([
        'first_name' => 'Jane',
        'email' => 'jane@example.com',
    ]);

    $result = $this->action->__invoke(
        application: $this->application,
        brokerGroup: $this->actor->defaultGroup,
        email: 'john',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->email->toBe('john@example.com');
});

it('filters by phone', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Person::factory()->for($this->application)->create([
        'first_name' => 'John',
        'mobile_phone' => '0412345678',
    ]);

    Person::factory()->for($this->application)->create([
        'first_name' => 'Jane',
        'mobile_phone' => '0498765432',
    ]);

    $result = $this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        phone: '0412',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->phone->toBe('0412345678');
});

it('combines multiple filters', function () {
    Person::factory()->for($this->application)->create([
        'first_name' => 'John',
        'last_name' => 'Doe',
    ]);

    Person::factory()->for($this->application)->create([
        'first_name' => 'John',
        'last_name' => 'Smith',
    ]);

    Person::factory()->for($this->application)->create([
        'first_name' => 'Jane',
        'last_name' => 'Doe',
    ]);

    $result = $this->action->__invoke(
        application: $this->application,
        brokerGroup: $this->actor->defaultGroup,
        firstName: 'john',
        lastName: 'doe',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->first_name->toBe('John')
        ->last_name->toBe('Doe');
});

it('limits returned results to 100', function () {
    Person::factory()
        ->for($this->application)
        ->count(120)
        ->create();

    expect($this->action->__invoke(
        application: $this->application,
        brokerGroup: $this->actor->defaultGroup,
    ))->toHaveCount(100);
});

it('excludes archived individuals', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Active',
            'archived_at' => null,
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Archived',
            'archived_at' => now(),
        ]);

    $result = $this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        firstName: 'A',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->first_name->toBe('Active');
});

it('only returns individuals owned by the application group', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $otherGroup = Group::factory()->newcrm()->create();

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Owned',
            'last_name' => 'Contact',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($otherGroup)
        ->create([
            'first_name' => 'NotOwned',
            'last_name' => 'Contact',
        ]);

    $result = $this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        lastName: 'Contact',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->first_name->toBe('Owned');
});

it('returns person instead of individual when orphaned person is already linked to it', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
        ]);

    Person::factory()->for($this->application)->create([
        'first_name' => 'Jane',
        'last_name' => 'Smith',
        'individual_id' => $individual->id,
    ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        firstName: 'Jane',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->contact_type->toBe(ApplicableEntityType::Person->value)
        ->first_name->toBe('Jane')
        ->last_name->toBe('Smith');
});

it('filters individuals and people by firstName for newcrm groups', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Person::factory()->for($this->application)->create([
        'first_name' => 'John',
        'last_name' => 'Doe',
    ]);

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Ed',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Jane',
        ]);

    $result = $this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        firstName: 'john',
    );

    expect($result)
        ->toHaveCount(2)
        ->sequence(
            fn ($item) => $item->first_name->toBe('John')->last_name->toBe('Doe'),
            fn ($item) => $item->first_name->toBe('John')->last_name->toBe('Ed'),
        );
});

it('returns only people for non-nodifi users on newcrm groups', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Person::factory()->for($this->application)->create([
        'first_name' => 'John',
        'last_name' => 'Doe',
    ]);

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
        ]);

    $result = $this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
        isNodifiUser: false,
    );

    expect($result)
        ->toBeInstanceOf(Collection::class)
        ->toHaveCount(1)
        ->and($result->first())
        ->toBeInstanceOf(Person::class)
        ->first_name->toBe('John')
        ->last_name->toBe('Doe');
});

it('excludes an individual already playing a role on the application', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Assigned',
            'last_name' => 'Contact',
        ]);

    $person = Person::factory()->for($this->application)->create([
        'individual_id' => $individual->id,
    ]);

    AddApplicationPart::make($this->application)
        ->add($person)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Available',
            'last_name' => 'Contact',
        ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        lastName: 'Contact',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->first_name->toBe('Available');
});

it('returns orphaned person instead of individual when person is linked', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create(['first_name' => 'Jane']);

    Person::factory()->for($this->application)->create([
        'first_name' => 'Jane',
        'individual_id' => $individual->id,
    ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        firstName: 'Jane',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->contact_type->toBe(ApplicableEntityType::Person->value)
        ->first_name->toBe('Jane');
});

it('excludes an individual under the same parent with the same kind', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $business = Business::factory()->for($this->application)->create();

    $businessPart = AddApplicationPart::make($this->application)
        ->add($business)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Existing',
            'last_name' => 'Director',
        ]);

    $person = Person::factory()->for($this->application)->create([
        'individual_id' => $individual->id,
    ]);

    AddApplicationPart::make($this->application)
        ->add($person)
        ->to($business)
        ->as(Part::director())
        ->save();

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Available',
            'last_name' => 'Director',
        ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        parentPart: $businessPart,
        partKindId: Part::director()->value,
        lastName: 'Director',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->first_name->toBe('Available');
});

it('shows an individual under a different parent entity with same kind', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $businessA = Business::factory()->for($this->application)->create();
    $businessB = Business::factory()->for($this->application)->create();

    AddApplicationPart::make($this->application)
        ->add($businessA)
        ->toLoan()
        ->as(Part::director())
        ->save();

    $businessPartB = AddApplicationPart::make($this->application)
        ->add($businessB)
        ->toLoan()
        ->as(Part::director())
        ->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create(['first_name' => 'Director']);

    $person = Person::factory()->for($this->application)->create([
        'individual_id' => $individual->id,
    ]);

    AddApplicationPart::make($this->application)
        ->add($person)
        ->to($businessA)
        ->as(Part::director())
        ->save();

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        parentPart: $businessPartB,
        partKindId: (string) Part::director(),
        firstName: 'Director',
    );

    expect($result->pluck('first_name')->toArray())
        ->toContain('Director');
});

it('shows an individual under the same parent with a different kind', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $business = Business::factory()->for($this->application)->create();

    $businessPart = AddApplicationPart::make($this->application)
        ->add($business)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create(['first_name' => 'MultiRole']);

    $person = Person::factory()->for($this->application)->create([
        'individual_id' => $individual->id,
    ]);

    AddApplicationPart::make($this->application)
        ->add($person)
        ->to($business)
        ->as(Part::director())
        ->save();

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        parentPart: $businessPart,
        partKindId: (string) Part::guarantor(),
        firstName: 'Multi',
    );

    expect($result->pluck('first_name')->toArray())
        ->toContain('MultiRole');
});

it('excludes an individual with roles on both loan and business when no context is provided', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $business = Business::factory()->for($this->application)->create();

    AddApplicationPart::make($this->application)
        ->add($business)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create(['first_name' => 'SpvDirector']);

    $person = Person::factory()->for($this->application)->create([
        'individual_id' => $individual->id,
    ]);

    AddApplicationPart::make($this->application)
        ->add($person)
        ->toLoan()
        ->as(Part::specialPurposeVehicle())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($person)
        ->to($business)
        ->as(Part::director())
        ->save();

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        firstName: 'Spv',
    );

    expect($result->pluck('first_name')->toArray())
        ->not->toContain('SpvDirector');
});

it('includes all people when no context is provided for a newcrm user', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $person = Person::factory()->for($this->application)->create([
        'first_name' => 'Assigned',
        'last_name' => 'Contact',
    ]);

    AddApplicationPart::make($this->application)
        ->add($person)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    Person::factory()->for($this->application)->create([
        'first_name' => 'Orphan',
        'last_name' => 'Contact',
    ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        lastName: 'Contact',
    );

    $people = $result->filter(fn ($r) => $r->contact_type === ApplicableEntityType::Person->value);

    expect($people->pluck('first_name')->toArray())
        ->toContain('Orphan')
        ->toContain('Assigned');
});

it('shows a person under a different parent when context is provided for a newcrm user', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $businessA = Business::factory()->for($this->application)->create();
    $businessB = Business::factory()->for($this->application)->create();

    AddApplicationPart::make($this->application)
        ->add($businessA)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    $businessPartB = AddApplicationPart::make($this->application)
        ->add($businessB)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    $person = Person::factory()->for($this->application)->create([
        'first_name' => 'DirectorA',
    ]);

    AddApplicationPart::make($this->application)
        ->add($person)
        ->to($businessA)
        ->as(Part::director())
        ->save();

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        parentPart: $businessPartB,
        partKindId: (string) Part::director(),
        firstName: 'Director',
    );

    $people = $result->filter(fn ($r) => $r->contact_type === ApplicableEntityType::Person->value);

    expect($people->pluck('first_name')->toArray())
        ->toContain('DirectorA');
});

it('excludes a person under the same parent with the same kind for a newcrm user', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $business = Business::factory()->for($this->application)->create();

    $businessPart = AddApplicationPart::make($this->application)
        ->add($business)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    $person = Person::factory()->for($this->application)->create([
        'first_name' => 'ExistingDirector',
    ]);

    AddApplicationPart::make($this->application)
        ->add($person)
        ->to($business)
        ->as(Part::director())
        ->save();

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        parentPart: $businessPart,
        partKindId: (string) Part::director(),
        firstName: 'Existing',
    );

    $people = $result->filter(fn ($r) => $r->contact_type === ApplicableEntityType::Person->value);

    expect($people->pluck('first_name')->toArray())
        ->not->toContain('ExistingDirector');
});

it('shows a person under the same parent with a different kind for a newcrm user', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $business = Business::factory()->for($this->application)->create();

    $businessPart = AddApplicationPart::make($this->application)
        ->add($business)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    $person = Person::factory()->for($this->application)->create([
        'first_name' => 'DirectorOnly',
    ]);

    AddApplicationPart::make($this->application)
        ->add($person)
        ->to($business)
        ->as(Part::director())
        ->save();

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        parentPart: $businessPart,
        partKindId: (string) Part::guarantor(),
        firstName: 'Director',
    );

    $people = $result->filter(fn ($r) => $r->contact_type === ApplicableEntityType::Person->value);

    expect($people->pluck('first_name')->toArray())
        ->toContain('DirectorOnly');
});

it('returns all people when no context is provided for a non-newcrm user', function () {
    $business = Business::factory()->for($this->application)->create();

    AddApplicationPart::make($this->application)
        ->add($business)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    $director = Person::factory()->for($this->application)->create([
        'first_name' => 'Director',
        'last_name' => 'Person',
    ]);

    AddApplicationPart::make($this->application)
        ->add($director)
        ->to($business)
        ->as(Part::director())
        ->save();

    Person::factory()->for($this->application)->create([
        'first_name' => 'Orphan',
        'last_name' => 'Contact',
    ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
    );

    expect($result)
        ->toHaveCount(2)
        ->sequence(
            fn ($item) => $item->first_name->toBe('Director')->last_name->toBe('Person'),
            fn ($item) => $item->first_name->toBe('Orphan')->last_name->toBe('Contact'),
        );
});

it('shows a person under a different parent when context is provided for a non-newcrm user', function () {
    $businessA = Business::factory()->for($this->application)->create();
    $businessB = Business::factory()->for($this->application)->create();

    AddApplicationPart::make($this->application)
        ->add($businessA)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    $businessPartB = AddApplicationPart::make($this->application)
        ->add($businessB)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    $person = Person::factory()->for($this->application)->create([
        'first_name' => 'DirectorA',
    ]);

    AddApplicationPart::make($this->application)
        ->add($person)
        ->to($businessA)
        ->as(Part::director())
        ->save();

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
        parentPart: $businessPartB,
        partKindId: (string) Part::director(),
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->first_name->toBe('DirectorA');
});

it('excludes a person under the same parent with the same kind for a non-newcrm user', function () {
    $business = Business::factory()->for($this->application)->create();

    $businessPart = AddApplicationPart::make($this->application)
        ->add($business)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    $person = Person::factory()->for($this->application)->create([
        'first_name' => 'ExistingDirector',
    ]);

    AddApplicationPart::make($this->application)
        ->add($person)
        ->to($business)
        ->as(Part::director())
        ->save();

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
        parentPart: $businessPart,
        partKindId: (string) Part::director(),
    );

    expect($result)->toHaveCount(0);
});

it('shows a person under the same parent with a different kind for a non-newcrm user', function () {
    $business = Business::factory()->for($this->application)->create();

    $businessPart = AddApplicationPart::make($this->application)
        ->add($business)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    $person = Person::factory()->for($this->application)->create([
        'first_name' => 'DirectorOnly',
    ]);

    AddApplicationPart::make($this->application)
        ->add($person)
        ->to($business)
        ->as(Part::director())
        ->save();

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
        parentPart: $businessPart,
        partKindId: (string) Part::guarantor(),
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->first_name->toBe('DirectorOnly');
});

it('returns all people but no individuals when no filters are set for a newcrm user', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Person::factory()->for($this->application)->create([
        'first_name' => 'Orphan',
        'last_name' => 'Person',
    ]);

    AddApplicationPart::make($this->application)
        ->add(Person::factory()->for($this->application)->create([
            'first_name' => 'Assigned',
            'last_name' => 'Applicant',
        ]))
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'CRM',
            'last_name' => 'Individual',
        ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
    );

    expect($result)
        ->toHaveCount(2)
        ->sequence(
            fn ($item) => $item
                ->toBeInstanceOf(Person::class)
                ->first_name->toBe('Assigned')
                ->last_name->toBe('Applicant'),
            fn ($item) => $item
                ->toBeInstanceOf(Person::class)
                ->first_name->toBe('Orphan')
                ->last_name->toBe('Person'),
        );
});

it('excludes root people when excludeRootIndividuals is true', function () {
    $rootPerson = Person::factory()->for($this->application)->create([
        'first_name' => 'Root',
        'last_name' => 'Applicant',
    ]);

    AddApplicationPart::make($this->application)
        ->add($rootPerson)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    Person::factory()->for($this->application)->create([
        'first_name' => 'Orphan',
        'last_name' => 'Contact',
    ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
        excludeRootIndividuals: true,
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->first_name->toBe('Orphan');
});

it('excludes root people and their linked individuals for newcrm groups when excludeRootIndividuals is true', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Root',
            'last_name' => 'Individual',
        ]);

    $rootPerson = Person::factory()->for($this->application)->create([
        'first_name' => 'Root',
        'last_name' => 'Person',
        'individual_id' => $individual->id,
    ]);

    AddApplicationPart::make($this->application)
        ->add($rootPerson)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Available',
            'last_name' => 'Individual',
        ]);

    Person::factory()->for($this->application)->create([
        'first_name' => 'Orphan',
        'last_name' => 'Contact',
    ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        excludeRootIndividuals: true,
        lastName: 'Individual',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->first_name->toBe('Available');
});

it('includes crm_id in the contact results for a newcrm group', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
        ]);

    Person::factory()->for($this->application)->create([
        'first_name' => 'John',
        'last_name' => 'Smith',
    ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        lastName: 'Smith',
    );

    expect($result)->toHaveCount(2);

    $person = $result->firstWhere('contact_type', ApplicableEntityType::Person->value);
    $individualResult = $result->firstWhere('contact_type', ApplicableEntityType::Individual->value);

    expect((string) $individualResult->crm_id)
        ->toBe((string) $individual->id)
        ->and($person->crm_id)
        ->toBeNull();
});
