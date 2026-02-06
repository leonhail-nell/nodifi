<?php

declare(strict_types=1);

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Crm\Individuals\Actions\UpdateIndividual;
use App\Data\FullAddress;
use App\Models\Application\Address;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Values\State;
use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Facades\Date;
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

it('can handle null addresses without errors', function () {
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
        residentialAddress: null,
        postalAddress: null,
        primaryBusinessLocation: null,
    );

    expect($updated)
        ->residential_address_id->toBeNull()
        ->postal_address_id->toBeNull()
        ->primary_business_location_id->toBeNull();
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
