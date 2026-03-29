<?php

declare(strict_types=1);

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\Enablement\Actions\SaveSecurityPropertyAddress;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Enablement');

beforeEach(function () {
    $this->application = Application::factory()->create();

    $this->application->purchases()->save(
        $this->purchase = Purchase::factory()->create()
    );

    $this->action = app(SaveSecurityPropertyAddress::class);
});

it('creates a new property address for a purchase', function () {
    expect($this->purchase->propertyAddress)->toBeNull();

    $addressData = new UpdateAddressData(
        street_number: '42',
        street_name: 'Commercial',
        street_type: 'Road',
        suburb: 'Melbourne',
        state: 'VIC',
        postcode: '3000',
        country: 'Australia',
    );

    $this->action->__invoke($this->purchase, $addressData);

    $this->purchase->refresh();

    expect($this->purchase->propertyAddress)
        ->not->toBeNull()
        ->street_number->toBe('42')
        ->street_name->toBe('Commercial')
        ->street_type->toBe('Road')
        ->suburb->toBe('Melbourne')
        ->state->toBe('VIC')
        ->postcode->toBe('3000')
        ->country->toBe('Australia');
});

it('updates an existing property address', function () {
    $address = Address::factory()->create([
        'street_number' => '1',
        'street_name' => 'Old',
        'street_type' => 'Street',
        'suburb' => 'Brisbane',
        'state' => 'QLD',
        'postcode' => '4000',
        'country' => 'Australia',
    ]);

    $this->purchase->propertyAddress()->associate($address)->save();

    $addressData = new UpdateAddressData(
        street_number: '99',
        street_name: 'New',
        street_type: 'Avenue',
        suburb: 'Perth',
        state: 'WA',
        postcode: '6000',
        country: 'Australia',
    );

    $this->action->__invoke($this->purchase->refresh(), $addressData);

    expect($this->purchase->fresh()->propertyAddress)
        ->id->toBe($address->id)
        ->street_number->toBe('99')
        ->street_name->toBe('New')
        ->suburb->toBe('Perth');
});

it('associates the address with the purchase application', function () {
    $addressData = new UpdateAddressData(
        street_number: '10',
        street_name: 'King',
        street_type: 'Street',
        suburb: 'Sydney',
        state: 'NSW',
        postcode: '2000',
        country: 'Australia',
    );

    $this->action->__invoke($this->purchase, $addressData);

    $address = $this->purchase->fresh()->propertyAddress;

    expect($address->application_id)->toBe($this->application->id);
});

it('does nothing when address data is empty', function () {
    $addressData = new UpdateAddressData(
        street_number: null,
        street_name: null,
        street_type: null,
        suburb: null,
        state: null,
        postcode: null,
        country: null,
    );

    $this->action->__invoke($this->purchase, $addressData);

    expect($this->purchase->fresh()->propertyAddress)->toBeNull();
});
