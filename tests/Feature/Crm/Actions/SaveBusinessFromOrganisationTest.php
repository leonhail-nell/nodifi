<?php

declare(strict_types=1);

use App\Crm\Actions\SaveBusinessFromOrganisation;
use App\Enums\TrustType;
use App\Enums\YesNo;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can create a new business from an organisation', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->company()
        ->create([
            'legal_name' => 'Acme Corporation Pty Ltd',
            'business_name' => 'Acme Corp',
            'abn' => '12345678901',
            'acn' => '123456789',
            'phone' => AustralianPhoneNumber::make('0298765432'),
            'website' => 'https://example.test',
            'business_background' => 'A test company background',
            'abn_registration_date' => Date::parse('2010-01-15'),
            'gst_registration_date' => Date::parse('2010-06-01'),
        ]);

    $business = app(SaveBusinessFromOrganisation::class)->__invoke(
        organisation: $organisation,
        application: $application,
    );

    expect($business)
        ->application_id->toEqual($application->id)
        ->organisation_id->toEqual($organisation->id)
        ->kind_id->toEqual($organisation->kind_id)
        ->business_legal_name->toBe('Acme Corporation Pty Ltd')
        ->registered_business_name->toBe('Acme Corp')
        ->abn_number->toBe('12345678901')
        ->acn_number->toBe('123456789')
        ->business_phone_number->toBe('0298765432')
        ->website->toBe('https://example.test')
        ->notes->toBe('A test company background')
        ->date_registered_abn->toEqual(Date::parse('2010-01-15'))
        ->date_registered_gst->toEqual(Date::parse('2010-06-01'))
        ->gst_registered->toBe(YesNo::Yes->value);
});

it('can update an existing business from an organisation', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->trust()
        ->create([
            'legal_name' => 'Smith Family Trust',
            'business_name' => 'Smith Trust',
            'abn' => '98765432101',
        ]);

    $existingBusiness = Business::factory()
        ->for($application)
        ->create([
            'business_legal_name' => 'Old Business Name',
            'abn_number' => '11111111111',
        ]);

    $business = app(SaveBusinessFromOrganisation::class)->__invoke(
        organisation: $organisation,
        application: $application,
        business: $existingBusiness,
    );

    expect($business)
        ->id->toBe($existingBusiness->id)
        ->application_id->toEqual($application->id)
        ->business_legal_name->toBe('Smith Family Trust')
        ->registered_business_name->toBe('Smith Trust')
        ->abn_number->toBe('98765432101');
});

it('can handle organisation with trust type', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->trust()
        ->create([
            'legal_name' => 'Test Trust',
            'trust_type' => TrustType::DiscretionaryTrust,
        ]);

    $business = app(SaveBusinessFromOrganisation::class)->__invoke(
        organisation: $organisation,
        application: $application,
    );

    expect($business)
        ->trust_type->toBe(TrustType::DiscretionaryTrust);
});

it('can handle organisation without phone number', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'legal_name' => 'Test Company',
            'phone' => null,
        ]);

    $business = app(SaveBusinessFromOrganisation::class)->__invoke(
        organisation: $organisation,
        application: $application,
    );

    expect($business)
        ->business_phone_number->toBeNull();
});

it('can handle organisation without gst registration date', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'legal_name' => 'Test Company',
            'gst_registration_date' => null,
        ]);

    $business = app(SaveBusinessFromOrganisation::class)->__invoke(
        organisation: $organisation,
        application: $application,
    );

    expect($business)
        ->gst_registered->toBe(YesNo::No->value);
});

it('can handle organisation with gst registration date', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'legal_name' => 'Test Company',
            'gst_registration_date' => Date::parse('2015-03-15'),
        ]);

    $business = app(SaveBusinessFromOrganisation::class)->__invoke(
        organisation: $organisation,
        application: $application,
    );

    expect($business)
        ->gst_registered->toBe(YesNo::Yes->value);
});

it('can create address with primary business location', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $businessAddress = Address::factory()->create([
        'street_number' => '123',
        'street_name' => 'Collins',
        'street_type' => 'Street',
        'suburb' => 'Melbourne',
        'state' => 'Victoria',
        'postcode' => '3000',
        'country' => 'Australia',
    ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->for($businessAddress, 'primaryBusinessLocation')
        ->create([
            'legal_name' => 'Melbourne Business Pty Ltd',
        ]);

    $business = app(SaveBusinessFromOrganisation::class)->__invoke(
        organisation: $organisation,
        application: $application,
    );

    expect($business->addresses)->toHaveCount(1);

    $address = $business->addresses->first();

    expect($address)
        ->not->toBeNull()
        ->application_id->toEqual($application->id)
        ->street_number->toBe('123')
        ->street_name->toBe('Collins')
        ->street_type->toBe('Street')
        ->suburb->toBe('Melbourne')
        ->state->toBe('Victoria')
        ->postcode->toBe('3000')
        ->country->toBe('Australia');
});

it('can update existing address', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $businessAddress = Address::factory()->create([
        'street_number' => '789',
        'street_name' => 'Queen',
        'street_type' => 'Street',
        'suburb' => 'Brisbane',
        'state' => 'Queensland',
        'postcode' => '4000',
        'country' => 'Australia',
    ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->for($businessAddress, 'primaryBusinessLocation')
        ->create([
            'legal_name' => 'Brisbane Business Pty Ltd',
        ]);

    $business = Business::factory()
        ->for($application)
        ->create();

    $existingAddress = Address::factory()->create([
        'application_id' => $application->id,
        'street_number' => '789',
        'street_name' => 'REPLACE ME',
        'street_type' => 'Street',
        'suburb' => 'Brisbane',
        'state' => 'Queensland',
        'postcode' => '4000',
        'country' => 'Australia',
    ]);

    $business->addresses()->attach($existingAddress->id);

    $originalAddressCount = $business->addresses()->count();

    $updatedBusiness = app(SaveBusinessFromOrganisation::class)->__invoke(
        organisation: $organisation,
        application: $application,
        business: $business,
    );

    expect($updatedBusiness->addresses()->count())
        ->toBe($originalAddressCount);

    expect($updatedBusiness->current_address)
        ->street_name->toBe('Queen');
});

it('can handle organisation without primary business location', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'legal_name' => 'Virtual Business Pty Ltd',
            'primary_business_location_id' => null,
        ]);

    $business = app(SaveBusinessFromOrganisation::class)->__invoke(
        organisation: $organisation,
        application: $application,
    );

    expect($business)
        ->business_legal_name->toBe('Virtual Business Pty Ltd')
        ->and($business->addresses)->toHaveCount(0);
});

it('can handle nullable fields', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'legal_name' => 'Minimal Business Pty Ltd',
            'business_name' => null,
            'abn' => null,
            'acn' => null,
            'phone' => null,
            'website' => null,
            'business_background' => null,
            'abn_registration_date' => null,
            'gst_registration_date' => null,
            'trust_type' => null,
        ]);

    $business = app(SaveBusinessFromOrganisation::class)->__invoke(
        organisation: $organisation,
        application: $application,
    );

    expect($business)
        ->business_legal_name->toBe('Minimal Business Pty Ltd')
        ->registered_business_name->toBeNull()
        ->abn_number->toBeNull()
        ->acn_number->toBeNull()
        ->business_phone_number->toBeNull()
        ->website->toBeNull()
        ->notes->toBeNull()
        ->date_registered_abn->toBeNull()
        ->date_registered_gst->toBeNull()
        ->gst_registered->toBe(YesNo::No->value)
        ->trust_type->toBeNull();
});
