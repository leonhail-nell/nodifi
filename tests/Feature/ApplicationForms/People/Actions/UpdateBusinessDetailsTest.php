<?php

declare(strict_types=1);

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\ApplicationForms\People\Actions\UpdateBusinessDetails;
use App\Enums\CommercialLending\AnzsicCode;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->action = app(UpdateBusinessDetails::class);

    $this->application = Application::factory()->create();

    $this->person = Person::factory()->create([
        'application_id' => $this->application->id,
        'is_sole_trader' => true,
        'abn' => '12345678901',
        'abn_registration_date' => Date::create(2015, 5, 15),
        'gst_registration_date' => Date::create(2018, 8, 20),
        'anzsic_code' => AnzsicCode::Code1334,
    ]);
});

it('updates business details on a sole trader person', function () {
    $result = $this->action->__invoke(
        person: $this->person,
        personData: UpdatePersonData::defaultOptional([
            'abn' => '98765432109',
            'abn_registration_date' => Date::create(2020, 1, 1),
            'gst_registration_date' => Date::create(2021, 6, 15),
            'anzsic_code' => AnzsicCode::Code0193,
        ]),
        addressData: UpdateAddressData::defaultOptional([])
    );

    expect($result)
        ->abn->toBe('98765432109')
        ->abn_registration_date->format('Y-m-d')->toBe('2020-01-01')
        ->gst_registration_date->format('Y-m-d')->toBe('2021-06-15')
        ->anzsic_code->toBe(AnzsicCode::Code0193);
});

it('updates only provided fields', function () {
    $result = $this->action->__invoke(
        person: $this->person,
        personData: UpdatePersonData::defaultOptional([
            'abn' => '11111111111',
        ]),
        addressData: UpdateAddressData::defaultOptional([])
    );

    expect($result)
        ->abn->toBe('11111111111')
        ->abn_registration_date->format('Y-m-d')->toBe('2015-05-15')
        ->gst_registration_date->format('Y-m-d')->toBe('2018-08-20')
        ->anzsic_code->toBe(AnzsicCode::Code1334);
});

it('creates a new primary business location address', function () {
    expect($this->person->primaryBusinessLocation)->toBeNull();

    $result = $this->action->__invoke(
        person: $this->person,
        personData: UpdatePersonData::defaultOptional([]),
        addressData: UpdateAddressData::defaultOptional([
            'street_number' => '123',
            'street_name' => 'Main',
            'street_type' => 'Street',
            'suburb' => 'Melbourne',
            'postcode' => '3000',
            'state' => 'VIC',
        ])
    );

    expect($result->primaryBusinessLocation)->not->toBeNull();
    expect($result->primaryBusinessLocation)
        ->street_number->toBe('123')
        ->street_name->toBe('Main')
        ->street_type->toBe('Street')
        ->suburb->toBe('Melbourne')
        ->postcode->toBe('3000')
        ->state->toBe('VIC');
});

it('updates an existing primary business location address', function () {
    $address = Address::factory()->create([
        'application_id' => $this->application->id,
        'street_number' => '456',
        'street_name' => 'Old',
        'street_type' => 'Road',
        'suburb' => 'Sydney',
        'postcode' => '2000',
        'state' => 'NSW',
    ]);

    $this->person->primaryBusinessLocation()->associate($address)->save();

    $result = $this->action->__invoke(
        person: $this->person->refresh(),
        personData: UpdatePersonData::defaultOptional([]),
        addressData: UpdateAddressData::defaultOptional([
            'street_number' => '789',
            'street_name' => 'New',
            'street_type' => 'Avenue',
            'suburb' => 'Brisbane',
            'postcode' => '4000',
            'state' => 'QLD',
        ])
    );

    expect($result->primaryBusinessLocation)
        ->id->toBe($address->id)
        ->street_number->toBe('789')
        ->street_name->toBe('New')
        ->street_type->toBe('Avenue')
        ->suburb->toBe('Brisbane')
        ->postcode->toBe('4000')
        ->state->toBe('QLD');
});

it('handles null values for dates', function () {
    $result = $this->action->__invoke(
        person: $this->person,
        personData: UpdatePersonData::defaultOptional([
            'abn' => '12345678901',
            'abn_registration_date' => null,
            'gst_registration_date' => null,
        ]),
        addressData: UpdateAddressData::defaultOptional([])
    );

    expect($result)
        ->abn->toBe('12345678901')
        ->abn_registration_date->toBeNull()
        ->gst_registration_date->toBeNull();
});
