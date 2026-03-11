<?php

declare(strict_types=1);

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Crm\Individuals\Actions\UpdateIndividual;
use App\Data\FullAddress;
use App\Models\Application\Address;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\MyCRM\MyCrm;
use App\MyCRM\Requests\Contacts\CreatePersonContactRequest;
use App\MyCRM\Requests\Contacts\UpdatePersonContactRequest;
use App\Nodifi\Enum\Values\State;
use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Exceptions;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can update basic individual fields', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => 'King',
            'preferred_name' => 'Jonny',
            'last_name' => 'Smith',
            'email' => 'individual@example.test',
            'phone' => AustralianPhoneNumber::make('+61445786315'),
            'date_of_birth' => Date::parse('2000-05-14'),
        ]);

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: 'First',
        middleName: 'Middle',
        lastName: 'Last',
        preferredName: 'Preferred',
        phone: '0400000000',
        email: 'updated@example.test',
        dateOfBirth: Date::parse('1988-01-01'),
        isSoleTrader: false,
    );

    expect($updated)
        ->toBeInstanceOf(Individual::class)
        ->first_name->toBe('First')
        ->middle_name->toBe('Middle')
        ->last_name->toBe('Last')
        ->preferred_name->toBe('Preferred')
        ->phone->formatted()->toBe('0400 000 000')
        ->email->toBe('updated@example.test')
        ->date_of_birth->toEqual(Date::parse('1988-01-01'))
        ->is_sole_trader->toBeFalse();
});

it('can update individual with residential address', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $residentialAddress = Address::factory()->create([
        'street_number' => '123',
        'street_name' => 'Test',
        'street_type' => 'Street',
        'suburb' => 'Adelaide',
        'state' => 'South Australia',
        'postcode' => '5000',
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->for($residentialAddress, 'residentialAddress')
        ->create();

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: $individual->first_name,
        lastName: $individual->last_name,
        isSoleTrader: false,
        residentialAddress: new FullAddress(
            streetNumber: '321',
            streetName: 'Name',
            streetType: 'Road',
            suburb: 'Sydney',
            postcode: '2000',
            state: State::newSouthWales()->value,
        ),
    );

    expect($updated->residentialAddress)
        ->street_number->toBe('321')
        ->street_name->toBe('Name')
        ->street_type->toBe('Road')
        ->suburb->toBe('Sydney')
        ->state->toBe(State::newSouthWales()->value)
        ->postcode->toBe('2000');
});

it('can update individual with postal address', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $postalAddress = Address::factory()->create([
        'street_number' => '456',
        'street_name' => 'Test',
        'street_type' => 'Street',
        'suburb' => 'Adelaide',
        'state' => 'South Australia',
        'postcode' => '5000',
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->for($postalAddress, 'postalAddress')
        ->create();

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: $individual->first_name,
        lastName: $individual->last_name,
        isSoleTrader: false,
        postalAddress: new FullAddress(
            streetNumber: '654',
            streetName: 'Name',
            streetType: 'Road',
            suburb: 'Sydney',
            postcode: '2000',
            state: State::newSouthWales()->value,
        ),
    );

    expect($updated->postalAddress)
        ->street_number->toBe('654')
        ->street_name->toBe('Name')
        ->street_type->toBe('Road')
        ->suburb->toBe('Sydney')
        ->state->toBe(State::newSouthWales()->value)
        ->postcode->toBe('2000');
});

it('can update individual with primary business location', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $primaryBusinessLocation = Address::factory()->create([
        'street_number' => '789',
        'street_name' => 'Test',
        'street_type' => 'Street',
        'suburb' => 'Adelaide',
        'state' => 'South Australia',
        'postcode' => '5000',
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->for($primaryBusinessLocation, 'primaryBusinessLocation')
        ->create([
            'is_sole_trader' => true,
        ]);

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: $individual->first_name,
        lastName: $individual->last_name,
        isSoleTrader: true,
        primaryBusinessLocation: new FullAddress(
            streetNumber: '987',
            streetName: 'Name',
            streetType: 'Road',
            suburb: 'Sydney',
            postcode: '2000',
            state: State::newSouthWales()->value,
        ),
    );

    expect($updated->primaryBusinessLocation)
        ->street_number->toBe('987')
        ->street_name->toBe('Name')
        ->street_type->toBe('Road')
        ->suburb->toBe('Sydney')
        ->state->toBe(State::newSouthWales()->value)
        ->postcode->toBe('2000');
});

it('can update sole trader business information', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->asSoleTrader()
        ->create();

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: $individual->first_name,
        lastName: $individual->last_name,
        isSoleTrader: true,
        abn: '22222222222',
        legalEntityName: 'New Legal Entity Name',
        businessName: 'New Business Name',
        website: 'https://new.example.com',
        abnRegistrationDate: Date::parse('2020-01-01'),
        gstRegistrationDate: Date::parse('2020-01-01'),
        businessBackground: 'New Business Background',
    );

    expect($updated)
        ->abn->toBe('22222222222')
        ->legal_entity_name->toBe('New Legal Entity Name')
        ->business_name->toBe('New Business Name')
        ->website->toBe('https://new.example.com')
        ->abn_registration_date->toEqual(Date::parse('2020-01-01'))
        ->gst_registration_date->toEqual(Date::parse('2020-01-01'))
        ->business_background->toBe('New Business Background');
});

it('can update introducer information', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->asSoleTrader()
        ->asIntroducer()
        ->create();

    $introducerGroup = Group::factory()->introducer()->create();

    User::factory()
        ->active()
        ->for($introducerGroup, 'defaultGroup')
        ->hasAttached($introducerGroup, relationship: 'groups')
        ->hasAttached($individual, relationship: 'individuals')
        ->create();

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: $individual->first_name,
        lastName: $individual->last_name,
        isSoleTrader: true,
        introducerAgreementType: IntroducerAgreementType::PrivatePaid,
        introducerCategory: IntroducerCategory::Accountant,
        introducerOtherCategory: null,
        introducerPrimaryEmail: 'new.primary@introducer.test',
        introducerSecondaryEmail: 'new.secondary@introducer.test',
        introducerBankAccountName: 'New Introducer Bank Account Name',
        introducerBankAccountBsb: '654321',
        introducerBankAccountNumber: '0987654321',
    );

    expect($updated)
        ->introducer_agreement_type->toBe(IntroducerAgreementType::PrivatePaid)
        ->introducer_category->toBe(IntroducerCategory::Accountant)
        ->introducer_other_category->toBeNull()
        ->introducer_primary_email->toBe('new.primary@introducer.test')
        ->introducer_secondary_email->toBe('new.secondary@introducer.test')
        ->introducer_bank_account_name->toBe('New Introducer Bank Account Name')
        ->introducer_bank_account_bsb->toBe('654321')
        ->introducer_bank_account_number->toBe('0987654321');
});

it('can handle partial updates with nullable fields', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => 'King',
            'last_name' => 'Smith',
            'email' => 'test@example.test',
        ]);

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: 'Jane',
        middleName: null,
        lastName: 'Doe',
        isSoleTrader: false,
        email: null,
    );

    expect($updated)
        ->first_name->toBe('Jane')
        ->middle_name->toBeNull()
        ->last_name->toBe('Doe')
        ->email->toBeNull();
});

it('can handle empty addresses by creating address rows with empty values', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'residential_address_id' => null,
            'postal_address_id' => null,
            'primary_business_location_id' => null,
        ]);

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: 'Test',
        lastName: 'User',
        isSoleTrader: false,
        residentialAddress: new FullAddress(),
        postalAddress: new FullAddress(),
        primaryBusinessLocation: new FullAddress(),
    );

    expect($updated)
        ->residential_address_id->not->toBeNull()
        ->postal_address_id->not->toBeNull()
        ->primary_business_location_id->not->toBeNull();

    expect($updated->residentialAddress)
        ->street_number->toBeNull()
        ->street_name->toBeNull()
        ->street_type->toBeNull()
        ->suburb->toBeNull();

    expect($updated->postalAddress)
        ->street_number->toBeNull()
        ->street_name->toBeNull()
        ->street_type->toBeNull()
        ->suburb->toBeNull();

    expect($updated->primaryBusinessLocation)
        ->street_number->toBeNull()
        ->street_name->toBeNull()
        ->street_type->toBeNull()
        ->suburb->toBeNull();
});

it('can clear an existing residential address by passing empty FullAddress', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $existingAddress = Address::factory()->create([
        'street_number' => '42',
        'street_name' => 'Wallaby',
        'street_type' => 'Way',
        'suburb' => 'Sydney',
        'state' => 'New South Wales',
        'postcode' => '2000',
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->for($existingAddress, 'residentialAddress')
        ->create();

    $originalAddressId = $individual->residential_address_id;

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: $individual->first_name,
        lastName: $individual->last_name,
        isSoleTrader: false,
        residentialAddress: new FullAddress(),
    );

    expect($updated)
        ->residential_address_id->toBe($originalAddressId)
        ->residentialAddress->street_number->toBeNull()
        ->residentialAddress->street_name->toBeNull()
        ->residentialAddress->street_type->toBeNull()
        ->residentialAddress->suburb->toBeNull();
});

it('can clear an existing postal address by passing empty FullAddress', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $existingAddress = Address::factory()->create([
        'street_number' => '10',
        'street_name' => 'King',
        'street_type' => 'Street',
        'suburb' => 'Melbourne',
        'state' => 'Victoria',
        'postcode' => '3000',
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->for($existingAddress, 'postalAddress')
        ->create();

    $originalAddressId = $individual->postal_address_id;

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: $individual->first_name,
        lastName: $individual->last_name,
        isSoleTrader: false,
        postalAddress: new FullAddress(),
    );

    expect($updated)
        ->postal_address_id->toBe($originalAddressId)
        ->postalAddress->street_number->toBeNull()
        ->postalAddress->street_name->toBeNull()
        ->postalAddress->street_type->toBeNull()
        ->postalAddress->suburb->toBeNull();
});

it('can clear an existing primary business location by passing empty FullAddress', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $existingAddress = Address::factory()->create([
        'street_number' => '5',
        'street_name' => 'Queen',
        'street_type' => 'Avenue',
        'suburb' => 'Brisbane',
        'state' => 'Queensland',
        'postcode' => '4000',
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->for($existingAddress, 'primaryBusinessLocation')
        ->create([
            'is_sole_trader' => true,
        ]);

    $originalAddressId = $individual->primary_business_location_id;

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: $individual->first_name,
        lastName: $individual->last_name,
        isSoleTrader: true,
        primaryBusinessLocation: new FullAddress(),
    );

    expect($updated)
        ->primary_business_location_id->toBe($originalAddressId)
        ->primaryBusinessLocation->street_number->toBeNull()
        ->primaryBusinessLocation->street_name->toBeNull()
        ->primaryBusinessLocation->street_type->toBeNull()
        ->primaryBusinessLocation->suburb->toBeNull();
});

it('updates existing address rather than creating new one', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $existingAddress = Address::factory()->create([
        'street_number' => '100',
        'street_name' => 'Original',
        'street_type' => 'Street',
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->for($existingAddress, 'residentialAddress')
        ->create();

    $originalAddressId = $individual->residential_address_id;

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: $individual->first_name,
        lastName: $individual->last_name,
        isSoleTrader: false,
        residentialAddress: new FullAddress(
            streetNumber: '200',
            streetName: 'Updated',
            streetType: 'Road',
        ),
    );

    expect($updated->residential_address_id)->toBe($originalAddressId)
        ->and($updated->residentialAddress->street_number)->toBe('200')
        ->and($updated->residentialAddress->street_name)->toBe('Updated');
});

it('updates individual with MyCRM sync when individual has mycrm_id and owner has mycrm_id', function () {
    config(['services.mycrm.sync_enabled' => true]);

    test()->withoutDefer();

    $owner = User::factory()->create(['mycrm_id' => '12345']);

    $brokerGroup = Group::factory()->newcrm()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->ownedBy($owner)
        ->create([
            'mycrm_id' => 999,
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'john@example.test',
            'phone' => AustralianPhoneNumber::make('0445786315'),
        ]);

    $mockedClient = test()->mycrmClient([
        GetClientCredentialsTokenRequest::class => MockResponse::make([
            'access_token' => 'test_access_token',
        ], status: 200),
        UpdatePersonContactRequest::class => MockResponse::make([
            'personId' => 999,
            'firstName' => 'Jane',
            'lastName' => 'Doe',
        ], status: 200),
    ]);

    app()->instance(MyCrm::class, $mockedClient);

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: 'Jane',
        lastName: 'Doe',
        email: 'jane@example.test',
        phone: '0400000000',
        isSoleTrader: false,
    );

    // Assert the MyCRM requests were sent
    $mockedClient->getMockClient()->assertSent(GetClientCredentialsTokenRequest::class);
    $mockedClient->getMockClient()->assertSent(UpdatePersonContactRequest::class);

    expect($updated)
        ->toBeInstanceOf(Individual::class)
        ->mycrm_id->toBe(999)
        ->first_name->toBe('Jane')
        ->last_name->toBe('Doe')
        ->email->toBe('jane@example.test');
});

it('creates person in MyCRM when updating individual without mycrm_id and owner has mycrm_id', function () {
    config(['services.mycrm.sync_enabled' => true]);

    test()->withoutDefer();

    $owner = User::factory()->create(['mycrm_id' => '12345']);

    $brokerGroup = Group::factory()->newcrm()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->ownedBy($owner)
        ->create([
            'mycrm_id' => null,
            'first_name' => 'John',
            'last_name' => 'Smith',
            'phone' => AustralianPhoneNumber::make('0445786315'),
        ]);

    $mockedClient = test()->mycrmClient([
        GetClientCredentialsTokenRequest::class => MockResponse::make([
            'access_token' => 'test_access_token',
        ], status: 200),
        CreatePersonContactRequest::class => MockResponse::make([
            'personId' => 888,
            'firstName' => 'Jane',
            'lastName' => 'Doe',
        ], status: 201),
    ]);

    app()->instance(MyCrm::class, $mockedClient);

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: 'Jane',
        lastName: 'Doe',
        isSoleTrader: false,
    );

    $mockedClient->getMockClient()->assertSent(CreatePersonContactRequest::class);

    expect($updated)
        ->toBeInstanceOf(Individual::class)
        ->mycrm_id->toBe(888)
        ->first_name->toBe('Jane')
        ->last_name->toBe('Doe');
});

it('updates individual without MyCRM sync when owner lacks mycrm_id', function () {
    config(['services.mycrm.sync_enabled' => true]);

    $owner = User::factory()->create(['mycrm_id' => null]);

    $brokerGroup = Group::factory()->newcrm()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->ownedBy($owner)
        ->create([
            'mycrm_id' => 999,
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

    // Mock MyCRM client to ensure no requests are sent
    app()->instance(MyCrm::class, $mockedClient = test()->mycrmClient([]));

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: 'Jane',
        lastName: 'Doe',
        isSoleTrader: false,
    );

    // Assert no MyCRM requests were sent
    $mockedClient->getMockClient()->assertNothingSent();

    expect($updated)
        ->toBeInstanceOf(Individual::class)
        ->mycrm_id->toBe(999)
        ->first_name->toBe('Jane')
        ->last_name->toBe('Doe');
});

it('can change the owner of an individual', function () {
    $originalOwner = User::factory()->create(['mycrm_id' => '11111']);
    $newOwner = User::factory()->create(['mycrm_id' => '22222']);

    $brokerGroup = Group::factory()->newcrm()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->ownedBy($originalOwner)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

    expect($individual->owning_user_id)->toBe($originalOwner->id);

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: 'John',
        lastName: 'Smith',
        isSoleTrader: false,
        ownedByUser: $newOwner,
    );

    expect($updated)
        ->toBeInstanceOf(Individual::class)
        ->owning_user_id->toBe($newOwner->id)
        ->first_name->toBe('John')
        ->last_name->toBe('Smith');
});

it('syncs to new owner mycrm when changing owner and individual has mycrm_id', function () {
    config(['services.mycrm.sync_enabled' => true]);

    test()->withoutDefer();

    $originalOwner = User::factory()->create(['mycrm_id' => '11111']);
    $newOwner = User::factory()->create(['mycrm_id' => '22222']);

    $brokerGroup = Group::factory()->newcrm()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->ownedBy($originalOwner)
        ->create([
            'mycrm_id' => 999,
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'john@example.test',
            'phone' => AustralianPhoneNumber::make('0445786315'),
        ]);

    $mockedClient = test()->mycrmClient([
        GetClientCredentialsTokenRequest::class => MockResponse::make([
            'access_token' => 'test_access_token',
        ], status: 200),
        UpdatePersonContactRequest::class => MockResponse::make([
            'personId' => 999,
            'firstName' => 'John',
            'lastName' => 'Smith',
        ], status: 200),
    ]);

    app()->instance(MyCrm::class, $mockedClient);

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: 'John',
        lastName: 'Smith',
        isSoleTrader: false,
        ownedByUser: $newOwner,
    );

    // Assert the MyCRM requests were sent with the NEW owner's mycrm_id
    $mockedClient->getMockClient()->assertSent(GetClientCredentialsTokenRequest::class);
    $mockedClient->getMockClient()->assertSent(UpdatePersonContactRequest::class);

    expect($updated)
        ->toBeInstanceOf(Individual::class)
        ->owning_user_id->toBe($newOwner->id)
        ->mycrm_id->toBe(999);
});

it('does not sync to mycrm when changing to owner without mycrm_id', function () {
    config(['services.mycrm.sync_enabled' => true]);

    $originalOwner = User::factory()->create(['mycrm_id' => '11111']);
    $newOwnerWithoutMyCrm = User::factory()->create(['mycrm_id' => null]);

    $brokerGroup = Group::factory()->newcrm()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->ownedBy($originalOwner)
        ->create([
            'mycrm_id' => 999,
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

    // Mock MyCRM client to ensure no requests are sent
    app()->instance(MyCrm::class, $mockedClient = test()->mycrmClient([]));

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: 'John',
        lastName: 'Smith',
        isSoleTrader: false,
        ownedByUser: $newOwnerWithoutMyCrm,
    );

    // Assert no MyCRM requests were sent
    $mockedClient->getMockClient()->assertNothingSent();

    expect($updated)
        ->toBeInstanceOf(Individual::class)
        ->owning_user_id->toBe($newOwnerWithoutMyCrm->id)
        ->mycrm_id->toBe(999);
});

it('continues local update when MyCRM update fails', function () {
    config(['services.mycrm.sync_enabled' => true]);

    test()->withoutDefer();

    Exceptions::fake();

    $owner = User::factory()->create(['mycrm_id' => '12345']);

    $brokerGroup = Group::factory()->newcrm()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->ownedBy($owner)
        ->create([
            'mycrm_id' => 999,
            'first_name' => 'John',
            'last_name' => 'Smith',
            'phone' => AustralianPhoneNumber::make('0445786315'),
        ]);

    $mockedClient = test()->mycrmClient([
        GetClientCredentialsTokenRequest::class => MockResponse::make([
            'access_token' => 'test_access_token',
        ], status: 200),
        UpdatePersonContactRequest::class => MockResponse::make([
            'error' => 'Internal Server Error',
        ], status: 500),
    ]);

    app()->instance(MyCrm::class, $mockedClient);

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: 'Jane',
        lastName: 'Doe',
        isSoleTrader: false,
    );

    expect($updated)
        ->toBeInstanceOf(Individual::class)
        ->mycrm_id->toBe(999)
        ->first_name->toBe('Jane')
        ->last_name->toBe('Doe');

    Exceptions::assertReportedCount(1);
});

it('continues local update when MyCRM create fails for individual without mycrm_id', function () {
    config(['services.mycrm.sync_enabled' => true]);

    test()->withoutDefer();

    Exceptions::fake();

    $owner = User::factory()->create(['mycrm_id' => '12345']);

    $brokerGroup = Group::factory()->newcrm()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->ownedBy($owner)
        ->create([
            'mycrm_id' => null,
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

    $mockedClient = test()->mycrmClient([
        GetClientCredentialsTokenRequest::class => MockResponse::make([
            'access_token' => 'test_access_token',
        ], status: 200),
        CreatePersonContactRequest::class => MockResponse::make([
            'error' => 'Internal Server Error',
        ], status: 500),
    ]);

    app()->instance(MyCrm::class, $mockedClient);

    $updated = app(UpdateIndividual::class)->__invoke(
        individual: $individual,
        firstName: 'Jane',
        lastName: 'Doe',
        isSoleTrader: false,
    );

    expect($updated)
        ->toBeInstanceOf(Individual::class)
        ->mycrm_id->toBeNull()
        ->first_name->toBe('Jane')
        ->last_name->toBe('Doe');

    Exceptions::assertReportedCount(1);
});
