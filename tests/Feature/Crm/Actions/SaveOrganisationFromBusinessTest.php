<?php

declare(strict_types=1);

use App\Crm\Actions\SaveOrganisationFromBusiness;
use App\Crm\Organisations\Exceptions\UnacknowledgedDuplicateOrganisationException;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can create a new organisation from a business', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $organisationKindId = \App\Nodifi\Enum\Kinds\Business::company()->value;

    $business = Business::factory()
        ->for($application)
        ->create([
            'kind_id' => $organisationKindId,
            'business_legal_name' => 'Acme Corporation Pty Ltd',
            'registered_business_name' => 'Acme Corp',
            'abn_number' => '12345678901',
            'acn_number' => '123456789',
            'business_phone_number' => '0298765432',
            'website' => 'https://example.test',
            'notes' => 'A test company background',
            'date_registered_abn' => Date::parse('2010-01-15'),
            'date_registered_gst' => Date::parse('2010-06-01'),
        ]);

    $organisation = app(SaveOrganisationFromBusiness::class)->__invoke(
        business: $business,
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: true,
    );

    expect($organisation)
        ->owning_broker_group_id->toBe($brokerGroup->id)
        ->kind_id->toBe($organisationKindId)
        ->legal_name->toBe('Acme Corporation Pty Ltd')
        ->business_name->toBe('Acme Corp')
        ->abn->toBe('12345678901')
        ->acn->toBe('123456789')
        ->website->toBe('https://example.test')
        ->business_background->toBe('A test company background')
        ->abn_registration_date->toEqual(Date::parse('2010-01-15'))
        ->gst_registration_date->toEqual(Date::parse('2010-06-01'))
        ->and($organisation->phone->value())->toBe('0298765432');
});

it('throws when strict duplicates exist regardless of acknowledgement', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'abn' => '12345678901',
        ]);

    $business = Business::factory()
        ->for($application)
        ->create([
            'kind_id' => \App\Nodifi\Enum\Kinds\Business::company()->value,
            'business_legal_name' => 'Different Name Pty Ltd',
            'abn_number' => '12345678901',
            'business_phone_number' => null,
        ]);

    app(SaveOrganisationFromBusiness::class)->__invoke(
        business: $business,
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: true,
    );
})->throws(UnacknowledgedDuplicateOrganisationException::class);

it('throws when allowable duplicates exist and not acknowledged', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'legal_name' => 'Acme Corporation Pty Ltd',
        ]);

    $business = Business::factory()
        ->for($application)
        ->create([
            'kind_id' => \App\Nodifi\Enum\Kinds\Business::company()->value,
            'business_legal_name' => 'Acme Corporation Pty Ltd',
            'abn_number' => null,
            'acn_number' => null,
            'business_phone_number' => null,
        ]);

    app(SaveOrganisationFromBusiness::class)->__invoke(
        business: $business,
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: false,
    );
})->throws(UnacknowledgedDuplicateOrganisationException::class);

it('allows creation when allowable duplicates are acknowledged', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'legal_name' => 'Acme Corporation Pty Ltd',
            'abn' => null,
            'acn' => null,
        ]);

    $business = Business::factory()
        ->for($application)
        ->create([
            'kind_id' => \App\Nodifi\Enum\Kinds\Business::company()->value,
            'business_legal_name' => 'Acme Corporation Pty Ltd',
            'abn_number' => null,
            'acn_number' => null,
            'business_phone_number' => null,
        ]);

    $organisation = app(SaveOrganisationFromBusiness::class)->__invoke(
        business: $business,
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: true,
    );

    expect($organisation)
        ->legal_name->toBe('Acme Corporation Pty Ltd');
});

it('creates address from business current address', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $business = Business::factory()
        ->for($application)
        ->create([
            'kind_id' => \App\Nodifi\Enum\Kinds\Business::company()->value,
            'business_legal_name' => 'Melbourne Business Pty Ltd',
            'business_phone_number' => null,
        ]);

    $address = Address::factory()->create([
        'application_id' => $application->id,
        'street_number' => '123',
        'street_name' => 'Collins',
        'street_type' => 'Street',
        'suburb' => 'Melbourne',
        'state' => 'Victoria',
        'postcode' => '3000',
        'country' => 'Australia',
    ]);

    $business->addresses()->attach($address->id);

    $organisation = app(SaveOrganisationFromBusiness::class)->__invoke(
        business: Business::find($business->id),
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: true,
    );

    expect($organisation->primaryBusinessLocation)
        ->not->toBeNull()
        ->street_number->toBe('123')
        ->street_name->toBe('Collins')
        ->street_type->toBe('Street')
        ->suburb->toBe('Melbourne')
        ->state->toBe('Victoria')
        ->postcode->toBe('3000')
        ->country->toBe('Australia');
});

it('handles business without current address', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $business = Business::factory()
        ->for($application)
        ->create([
            'kind_id' => \App\Nodifi\Enum\Kinds\Business::company()->value,
            'business_legal_name' => 'Virtual Business Pty Ltd',
            'business_phone_number' => null,
        ]);

    $organisation = app(SaveOrganisationFromBusiness::class)->__invoke(
        business: $business,
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: true,
    );

    expect($organisation)
        ->legal_name->toBe('Virtual Business Pty Ltd')
        ->primary_business_location_id->toBeNull();
});

it('handles business without phone number', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $business = Business::factory()
        ->for($application)
        ->create([
            'kind_id' => \App\Nodifi\Enum\Kinds\Business::company()->value,
            'business_legal_name' => 'Test Company',
            'business_phone_number' => null,
        ]);

    $organisation = app(SaveOrganisationFromBusiness::class)->__invoke(
        business: $business,
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: true,
    );

    expect($organisation)
        ->phone->toBeNull();
});

it('handles trust type', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $business = Business::factory()
        ->for($application)
        ->create([
            'kind_id' => \App\Nodifi\Enum\Kinds\Business::trust()->value,
            'business_legal_name' => 'Smith Family Trust',
            'trust_type' => \App\Enums\TrustType::DiscretionaryTrust,
            'business_phone_number' => null,
        ]);

    $organisation = app(SaveOrganisationFromBusiness::class)->__invoke(
        business: $business,
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: true,
    );

    expect($organisation)
        ->trust_type->toBe(\App\Enums\TrustType::DiscretionaryTrust);
});

it('handles nullable fields', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $business = Business::factory()
        ->for($application)
        ->create([
            'kind_id' => \App\Nodifi\Enum\Kinds\Business::company()->value,
            'business_legal_name' => 'Minimal Business Pty Ltd',
            'registered_business_name' => null,
            'abn_number' => null,
            'acn_number' => null,
            'business_phone_number' => null,
            'website' => null,
            'notes' => null,
            'date_registered_abn' => null,
            'date_registered_gst' => null,
            'trust_type' => null,
        ]);

    $organisation = app(SaveOrganisationFromBusiness::class)->__invoke(
        business: $business,
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: true,
    );

    expect($organisation)
        ->legal_name->toBe('Minimal Business Pty Ltd')
        ->business_name->toBeNull()
        ->abn->toBeNull()
        ->acn->toBeNull()
        ->phone->toBeNull()
        ->website->toBeNull()
        ->business_background->toBeNull()
        ->abn_registration_date->toBeNull()
        ->gst_registration_date->toBeNull()
        ->trust_type->toBeNull();
});

it('links business back to organisation', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $business = Business::factory()
        ->for($application)
        ->create([
            'kind_id' => \App\Nodifi\Enum\Kinds\Business::company()->value,
            'business_legal_name' => 'Test Pty Ltd',
            'organisation_id' => null,
            'business_phone_number' => null,
        ]);

    $organisation = app(SaveOrganisationFromBusiness::class)->__invoke(
        business: $business,
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: true,
    );

    expect($business->refresh())
        ->organisation_id->toBe($organisation->id);
});
