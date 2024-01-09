<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\DataTransferObjects\Address;
use App\Models\Application\Address as ApplicationAddress;
use App\Models\Application\Occupancy;
use App\Models\Application\Reference;
use Illuminate\Support\Facades\Date;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('correctly maps an address object', function () {
    expect(
        Address::fromModel($this->traveler->getApplication()->getPrimaryPerson()->current_occupancy)->toArray()
    )->toMatchSnapshot();
});

it('handles occupancy with missing address', function () {
    $occupancy = $this->traveler->getApplication()->getPrimaryPerson()->current_occupancy;
    $occupancy->address()->delete();

    expect(Address::fromModel($occupancy))->toBeNull();
});

it('sorts occupancy correct order', function () {
    $person = $this->traveler->getApplication()->getPrimaryPerson();
    $person->current_occupancy->update([
        'start_date' => Date::parse('2023-01-02'),
    ]);
    $person->previous_occupancy->update([
        'start_date' => Date::parse('2013-01-01'),
        'end_date' => Date::parse('2020-03-01'),
    ]);

    $previousOccupancy = $person->occupancies()->save(
        Occupancy::factory()->ownerOccupied()->previous()->create([
            'start_date' => Date::parse('2020-03-01'),
            'end_date' => Date::parse('2023-01-02'),
        ])
    );

    $previousAddress = $this->traveler->getApplication()->addresses()->save(
        ApplicationAddress::factory()->make()
    );
    $previousAddress->occupancies()->save($previousOccupancy);

    $person->refresh();

    $addressList = Address::fromPerson($person);

    expect($addressList[0]->toArray()['startDate'])->toBe('01/2023');
    expect($addressList[1]->toArray()['startDate'])->toBe('03/2020');
    expect($addressList[2]->toArray()['startDate'])->toBe('01/2013');
});

it('omits address that is not from australia', function () {
    $occupancy = Occupancy::factory()->previous()->create([
        'address_id' => ApplicationAddress::factory()->newZealand(),
    ]);

    expect(Address::fromModel($occupancy))->toBeNull();
});

it('omits address when state is outside australia', function () {
    $occupancy = Occupancy::factory()->previous()->create([
        'address_id' => ApplicationAddress::factory()->make([
            'state' => 'Outside Australia',
            'country' => null,
        ]),
    ]);

    expect(Address::fromModel($occupancy))->toBeNull();
});

it('assumes empty country is australia', function (?string $country) {
    $occupancy = Occupancy::factory()->previous()->create([
        'address_id' => ApplicationAddress::factory()->create([
            'country' => $country,
        ]),
    ]);

    expect(Address::fromModel($occupancy))->not->toBeNull();
})->with('countryProvider');

it('does not permit a non australian address', function (string $country) {
    $occupancy = Occupancy::factory()->previous()->create([
        'address_id' => ApplicationAddress::factory()->create([
            'country' => $country,
        ]),
    ]);

    expect(Address::fromModel($occupancy))->toBeNull();
})->with('internationalProvider');

dataset('countryProvider', function () {
    return [
        'Australia' => ['Australia'],
        'Null' => [null],
    ];
});

dataset('internationalProvider', function () {
    return [
        'Philippines' => ['Philippines'],
        'New Zealand' => ['New Zealand'],
    ];
});

it('should have property contact details from address reference', function () {
    $address = ApplicationAddress::factory()->create();

    $occupancy = Occupancy::factory()->current()->create([
        'residential_situation' => 'Living With Parents',
    ]);
    $address->occupancies()->save($occupancy);

    $address->references()->save(
        Reference::factory()->create([
            'kind_id' => '3-12',
            'name' => 'Jane Smith',
            'phone' => '0413688492',
        ])
    );

    $addressDto = Address::fromModel($occupancy);
    expect($addressDto->propertyContactName)->toBe('Jane Smith');
    expect($addressDto->propertyContactNumber)->toBe('0413688492');
});
