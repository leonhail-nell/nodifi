<?php

declare(strict_types=1);

use App\Crm\Individuals\Actions\CreateIndividual;
use App\Crm\Individuals\Exceptions\UnacknowledgedDuplicateIndividualException;
use App\Jobs\Crm\SyncIndividualWithMyCrmJob;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('throws if attempting to create an individual without acknowledging duplicates', function () {
    $broker = User::factory()->create();

    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

    expect(fn () => app(CreateIndividual::class)->__invoke(
        ownedByUser: $broker,
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'John',
        lastName: 'Smith',
    ))->toThrow(UnacknowledgedDuplicateIndividualException::class);
});

it('creates an individual', function () {
    $broker = User::factory()->create();

    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    expect(app(CreateIndividual::class)->__invoke(
        ownedByUser: $broker,
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'John',
        lastName: 'Smith',
        middleName: 'King',
        preferredName: 'Jonny',
        phone: '0445786315',
        email: 'individual@example.test',
    ))
        ->toBeInstanceOf(Individual::class)
        ->first_name->toBe('John')
        ->last_name->toBe('Smith')
        ->middle_name->toBe('King')
        ->preferred_name->toBe('Jonny')
        ->display_name->toBe('John (Jonny) King Smith')
        ->phone->value()->toBe('0445786315')
        ->email->toBe('individual@example.test');
});

it('creates a duplicate individual if acknowledged', function () {
    $broker = User::factory()->create();

    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'individual1@example.test',
        ]);

    expect(app(CreateIndividual::class)->__invoke(
        ownedByUser: $broker,
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'John',
        lastName: 'Smith',
        duplicatesChecked: true,
        email: 'individual2@example.test',
    ))
        ->toBeInstanceOf(Individual::class)
        ->first_name->toBe('John')
        ->last_name->toBe('Smith')
        ->display_name->toBe('John Smith')
        ->email->toBe('individual2@example.test');
});

it('creates an individual with external id', function () {
    $broker = User::factory()->create();

    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    expect(app(CreateIndividual::class)->__invoke(
        ownedByUser: $broker,
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'John',
        lastName: 'Smith',
        externalId: 'SF_CONTACT_123',
    ))
        ->toBeInstanceOf(Individual::class)
        ->first_name->toBe('John')
        ->last_name->toBe('Smith')
        ->external_id->toBe('SF_CONTACT_123');
});

it('creates an individual with date of birth', function () {
    $broker = User::factory()->create();

    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    expect(app(CreateIndividual::class)->__invoke(
        ownedByUser: $broker,
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'John',
        lastName: 'Smith',
        dateOfBirth: Date::parse('1990-05-15'),
    ))
        ->toBeInstanceOf(Individual::class)
        ->first_name->toBe('John')
        ->last_name->toBe('Smith')
        ->date_of_birth->toDateString()->toBe('1990-05-15');
});

it('creates an individual with both external id and date of birth', function () {
    $user = User::factory()->create();

    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    expect(app(CreateIndividual::class)->__invoke(
        ownedByUser: $user,
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'John',
        lastName: 'Smith',
        externalId: 'SF_CONTACT_456',
        dateOfBirth: Date::parse('1985-12-25'),
    ))
        ->toBeInstanceOf(Individual::class)
        ->first_name->toBe('John')
        ->last_name->toBe('Smith')
        ->external_id->toBe('SF_CONTACT_456')
        ->date_of_birth->toDateString()->toBe('1985-12-25');
});

it('creates an individual as a sole trader with business details', function () {
    $broker = User::factory()->create();

    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    expect(app(CreateIndividual::class)->__invoke(
        ownedByUser: $broker,
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'John',
        lastName: 'Smith',
        isSoleTrader: true,
        businessName: 'Smith Enterprises',
        website: 'https://smithenterprises.com.au',
        abnRegistrationDate: Date::parse('2015-06-01'),
        gstRegistrationDate: Date::parse('2015-07-01'),
    ))
        ->toBeInstanceOf(Individual::class)
        ->first_name->toBe('John')
        ->last_name->toBe('Smith')
        ->is_sole_trader->toBeTrue()
        ->business_name->toBe('Smith Enterprises')
        ->website->toBe('https://smithenterprises.com.au')
        ->abn_registration_date->toDateString()->toBe('2015-06-01')
        ->gst_registration_date->toDateString()->toBe('2015-07-01');
});

it('creates an individual with residential address', function () {
    $broker = User::factory()->create();

    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $residentialAddress = new \App\Data\FullAddress(
        suburb: 'Sydney',
        state: 'NSW',
        postcode: '2000',
        country: 'Australia',
        fullAddress: '123 Main Street',
    );

    $individual = app(CreateIndividual::class)->__invoke(
        ownedByUser: $broker,
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'John',
        lastName: 'Smith',
        residentialAddress: $residentialAddress,
    );

    expect($individual)
        ->toBeInstanceOf(Individual::class)
        ->first_name->toBe('John')
        ->last_name->toBe('Smith')
        ->residential_address_id->not->toBeNull();

    expect($individual->residentialAddress)
        ->suburb->toBe('Sydney')
        ->state->toBe('NSW')
        ->postcode->toBe('2000');
});

it('creates an individual with postal address', function () {
    $broker = User::factory()->create();

    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $postalAddress = new \App\Data\FullAddress(
        suburb: 'Melbourne',
        state: 'VIC',
        postcode: '3000',
        country: 'Australia',
        fullAddress: '456 Elizabeth Street',
    );

    $individual = app(CreateIndividual::class)->__invoke(
        ownedByUser: $broker,
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'Jane',
        lastName: 'Doe',
        postalAddress: $postalAddress,
    );

    expect($individual)
        ->toBeInstanceOf(Individual::class)
        ->first_name->toBe('Jane')
        ->last_name->toBe('Doe')
        ->postal_address_id->not->toBeNull();

    expect($individual->postalAddress)
        ->suburb->toBe('Melbourne')
        ->state->toBe('VIC')
        ->postcode->toBe('3000');
});

it('creates an individual with both residential and postal addresses', function () {
    $broker = User::factory()->create();

    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $residentialAddress = new \App\Data\FullAddress(
        suburb: 'Sydney',
        state: 'NSW',
        postcode: '2000',
        country: 'Australia',
        fullAddress: '123 Main Street',
    );

    $postalAddress = new \App\Data\FullAddress(
        suburb: 'Melbourne',
        state: 'VIC',
        postcode: '3000',
        country: 'Australia',
        fullAddress: '456 Elizabeth Street',
    );

    $individual = app(CreateIndividual::class)->__invoke(
        ownedByUser: $broker,
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'Jane',
        lastName: 'Doe',
        residentialAddress: $residentialAddress,
        postalAddress: $postalAddress,
    );

    expect($individual)
        ->toBeInstanceOf(Individual::class)
        ->residential_address_id->not->toBeNull()
        ->postal_address_id->not->toBeNull();

    expect($individual->residentialAddress)
        ->suburb->toBe('Sydney')
        ->state->toBe('NSW');

    expect($individual->postalAddress)
        ->suburb->toBe('Melbourne')
        ->state->toBe('VIC');
});

it('creates a complete sole trader individual with all fields', function () {
    $broker = User::factory()->create();

    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $residentialAddress = new \App\Data\FullAddress(
        suburb: 'Brisbane',
        state: 'QLD',
        postcode: '4000',
        country: 'Australia',
        fullAddress: '789 George Street',
    );

    $postalAddress = new \App\Data\FullAddress(
        suburb: 'Brisbane',
        state: 'QLD',
        postcode: '4001',
        country: 'Australia',
        fullAddress: 'PO Box 123',
    );

    $individual = app(CreateIndividual::class)->__invoke(
        ownedByUser: $broker,
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'Sarah',
        lastName: 'Johnson',
        middleName: 'Marie',
        preferredName: 'Sally',
        phone: '0412345678',
        email: 'sarah@example.test',
        externalId: 'SF_CONTACT_789',
        dateOfBirth: Date::parse('1985-03-20'),
        marketingConsent: true,
        isSoleTrader: true,
        residentialAddress: $residentialAddress,
        postalAddress: $postalAddress,
        businessName: 'Johnson Consulting',
        website: 'https://johnsonconsulting.com.au',
        abnRegistrationDate: Date::parse('2010-01-15'),
        gstRegistrationDate: Date::parse('2010-02-01'),
    );

    expect($individual)
        ->toBeInstanceOf(Individual::class)
        ->first_name->toBe('Sarah')
        ->middle_name->toBe('Marie')
        ->preferred_name->toBe('Sally')
        ->last_name->toBe('Johnson')
        ->phone->value()->toBe('0412345678')
        ->email->toBe('sarah@example.test')
        ->external_id->toBe('SF_CONTACT_789')
        ->date_of_birth->toDateString()->toBe('1985-03-20')
        ->marketing_consent->toBeTrue()
        ->is_sole_trader->toBeTrue()
        ->business_name->toBe('Johnson Consulting')
        ->website->toBe('https://johnsonconsulting.com.au')
        ->abn_registration_date->toDateString()->toBe('2010-01-15')
        ->gst_registration_date->toDateString()->toBe('2010-02-01')
        ->residential_address_id->not->toBeNull()
        ->postal_address_id->not->toBeNull();

    expect($individual->residentialAddress->suburb)->toBe('Brisbane');
    expect($individual->postalAddress->suburb)->toBe('Brisbane');
});

it('dispatches sync job when owner has mycrm_id', function () {
    Bus::fake();

    $broker = User::factory()->create(['mycrm_id' => '12345']);

    $brokerGroup = Group::factory()->newcrm()->create();

    $individual = app(CreateIndividual::class)->__invoke(
        ownedByUser: $broker,
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'John',
        lastName: 'Smith',
        email: 'john@example.test',
        phone: '0445786315',
        marketingConsent: true,
    );

    Bus::assertDispatched(SyncIndividualWithMyCrmJob::class, fn ($job) => $job->individual->is($individual));
});

it('dispatches sync job even when owner has mycrm_id and sync would fail', function () {
    Bus::fake();

    $broker = User::factory()->create(['mycrm_id' => '12345']);

    $brokerGroup = Group::factory()->newcrm()->create();

    $individual = app(CreateIndividual::class)->__invoke(
        ownedByUser: $broker,
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'John',
        lastName: 'Smith',
        email: 'john@example.test',
        phone: '0445786315',
    );

    expect($individual)
        ->toBeInstanceOf(Individual::class)
        ->first_name->toBe('John')
        ->last_name->toBe('Smith');

    Bus::assertDispatched(SyncIndividualWithMyCrmJob::class, fn ($job) => $job->individual->is($individual));
});

it('dispatches sync job to queue rather than running inline', function () {
    Bus::fake();

    $broker = User::factory()->create(['mycrm_id' => '12345']);

    $brokerGroup = Group::factory()->newcrm()->create();

    $individual = app(CreateIndividual::class)->__invoke(
        ownedByUser: $broker,
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'John',
        lastName: 'Smith',
        email: 'john@example.test',
        phone: '0445786315',
    );

    // Individual created locally — sync job dispatched to queue, not run inline
    expect($individual)
        ->toBeInstanceOf(Individual::class)
        ->mycrm_id->toBeNull();

    Bus::assertDispatched(SyncIndividualWithMyCrmJob::class, fn ($job) => $job->individual->is($individual));
});

it('does dispatches sync job when owner lacks mycrm_id but makes no changes', function () {
    Bus::fake();

    $broker = User::factory()->create(['mycrm_id' => null]);

    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $individual = app(CreateIndividual::class)->__invoke(
        ownedByUser: $broker,
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'Jane',
        lastName: 'Doe',
        email: 'jane@example.test',
    );

    Bus::assertDispatched(function (SyncIndividualWithMyCrmJob $job) use ($individual) {
        expect($job->individual->is($individual))->toBeTrue();

        return true;
    });

    expect($individual)
        ->toBeInstanceOf(Individual::class)
        ->first_name->toBe('Jane')
        ->last_name->toBe('Doe')
        ->email->toBe('jane@example.test');
});
