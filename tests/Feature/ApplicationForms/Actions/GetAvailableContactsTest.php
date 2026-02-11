<?php

declare(strict_types=1);

use App\ApplicationForms\Actions\GetAvailableContacts;
use App\ApplicationForms\Data\Responses\ContactData;
use App\ApplicationForms\Enums\ContactType;
use App\Enums\Crm;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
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

it('returns orphaned people on the application', function () {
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

    expect($this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
    ))
        ->toHaveCount(1)
        ->{0}->toBeInstanceOf(ContactData::class)
        ->{0}->contactType->toBe(ContactType::Person)
        ->{0}->firstName->toBe('John')
        ->{0}->lastName->toBe('Doe')
        ->{0}->middleName->toBe('William')
        ->{0}->email->toBe('john.doe@example.com')
        ->{0}->phone->toBe('0412345678');
});

it('returns individuals for newcrm groups', function () {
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

    expect($this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
    ))
        ->toHaveCount(1)
        ->{0}->toBeInstanceOf(ContactData::class)
        ->{0}->contactType->toBe(ContactType::Individual)
        ->{0}->firstName->toBe('Jane')
        ->{0}->lastName->toBe('Smith');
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
    ))->toHaveCount(0);
});

it('combines orphaned people and individuals for newcrm groups', function () {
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

    expect($this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
    ))->toHaveCount(2)
        ->{0}->toBeInstanceOf(ContactData::class)
        ->{0}->contactType->toBe(ContactType::Individual)
        ->{0}->firstName->toBe('Jane')
        ->{0}->lastName->toBe('Smith')
        ->{1}->toBeInstanceOf(ContactData::class)
        ->{1}->contactType->toBe(ContactType::Person)
        ->{1}->firstName->toBe('John')
        ->{1}->lastName->toBe('Doe');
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

    expect($this->action->__invoke(
        application: $this->application,
        brokerGroup: $this->actor->defaultGroup,
        firstName: 'john',
    ))
        ->toHaveCount(1)
        ->{0}->firstName->toBe('John');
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

    expect($this->action->__invoke(
        application: $this->application,
        brokerGroup: $this->actor->defaultGroup,
        lastName: 'doe',
    ))
        ->toHaveCount(1)
        ->{0}->lastName->toBe('Doe');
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

    expect($this->action->__invoke(
        application: $this->application,
        brokerGroup: $this->actor->defaultGroup,
        email: 'john',
    ))
        ->toHaveCount(1)
        ->{0}->email->toBe('john@example.com');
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

    expect($this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
        phone: '0412',
    ))
        ->toHaveCount(1)
        ->{0}->phone->toBe('0412345678');
});

it('filters by middleName', function () {
    Person::factory()->for($this->application)->create([
        'first_name' => 'John',
        'middle_name' => 'William',
    ]);

    Person::factory()->for($this->application)->create([
        'first_name' => 'Jane',
        'middle_name' => 'Marie',
    ]);

    expect($this->action->__invoke(
        application: $this->application,
        brokerGroup: $this->actor->defaultGroup,
        middleName: 'will',
    ))
        ->toHaveCount(1)
        ->{0}->middleName->toBe('William');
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

    expect($this->action->__invoke(
        application: $this->application,
        brokerGroup: $this->actor->defaultGroup,
        firstName: 'john',
        lastName: 'doe',
    ))
        ->toHaveCount(1)
        ->{0}->firstName->toBe('John')
        ->{0}->lastName->toBe('Doe');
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

    expect($this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
    ))
        ->toHaveCount(1)
        ->{0}->firstName->toBe('Active');
});

it('only returns individuals owned by the application group', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $otherGroup = Group::factory()->newcrm()->create();

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Owned',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($otherGroup)
        ->create([
            'first_name' => 'NotOwned',
        ]);

    expect($this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
    ))
        ->toHaveCount(1)
        ->{0}->firstName->toBe('Owned');
});

it('does not duplicate an individual when an orphaned person is linked to it', function () {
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

    expect($this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
    ))
        ->toHaveCount(1)
        ->{0}->toBeInstanceOf(ContactData::class)
        ->{0}->contactType->toBe(ContactType::Individual)
        ->{0}->firstName->toBe('Jane')
        ->{0}->lastName->toBe('Smith');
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

    expect($this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
        firstName: 'john',
    ))
        ->toHaveCount(2)
        ->{0}->firstName->toBe('John')
        ->{0}->lastName->toBe('Doe')
        ->{1}->firstName->toBe('John')
        ->{1}->lastName->toBe('Ed');
});
