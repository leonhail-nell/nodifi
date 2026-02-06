<?php

declare(strict_types=1);

use App\Models\Application\Address;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Models');

it('returns street', function (Address $address, string $expected): void {
    $this->assertEquals($expected, $address->street);
})->with('itReturnsStreetProvider');

it('returns full address', function (Address $address, string $expected): void {
    $this->assertEquals($expected, $address->fullAddress());
})->with('itReturnsFullAddressProvider');

it('splits unit number and street number', function (
    Address $address,
    ?string $expectedUnitNumber,
    ?string $expectedStreetNumber,
) {
    $this->assertSame($expectedUnitNumber, $address->unit_number);
    $this->assertSame($expectedStreetNumber, $address->street_number);
})->with('unitStreetNumberProvider');

it('handles unit number for line one', function () {
    $this->assertSame('1A/262 Marion Road', Address::make([
        'street_number' => '1A/262',
        'street_name' => 'Marion',
        'street_type' => 'Road',
    ])->address_line1);
});

it('handles no unit number for line one', function () {
    $this->assertSame('262 Marion Road', Address::make([
        'street_number' => '262',
        'street_name' => 'Marion',
        'street_type' => 'Road',
    ])->address_line1);
});

it('handles no street number for line one', function () {
    $this->assertSame('1A/ Marion Road', Address::make([
        'street_number' => '1A/',
        'street_name' => 'Marion',
        'street_type' => 'Road',
    ])->address_line1);
});

it('identifies outside australia', function (
    ?string $state,
    ?string $country,
    bool $expected,
): void {
    $this->assertSame($expected, Address::make([
        'state' => $state,
        'country' => $country,
    ])->isOutsideAustralia());
})->with('stateCountryProvider');

it('returns complete address', function (Address $address, string $expected): void {
    $this->assertEquals($expected, $address->complete);
})->with('completeAddressProvider');

it('returns address line 2', function (Address $address, string $expected): void {
    $this->assertEquals($expected, $address->address_line2);
})->with('addressLine2Provider');

it('omits country when australia', function () {
    $address = Address::make([
        'street_number' => '123',
        'street_name' => 'Fake',
        'street_type' => 'Street',
        'suburb' => 'Adelaide',
        'state' => 'SA',
        'postcode' => '5000',
        'country' => 'Australia',
    ]);

    $this->assertSame('123 Fake Street Adelaide SA 5000', $address->complete);
    $this->assertSame('123 Fake Street, Adelaide, SA, 5000', $address->fullAddress());
});

it('includes country when not australia', function () {
    $address = Address::make([
        'street_number' => '123',
        'street_name' => 'Fake',
        'street_type' => 'Street',
        'suburb' => 'Auckland',
        'postcode' => '0600',
        'country' => 'New Zealand',
    ]);

    $this->assertSame('123 Fake Street Auckland 0600 New Zealand', $address->complete);
    $this->assertSame('123 Fake Street, Auckland, 0600, New Zealand', $address->fullAddress());
});

it('handles missing country', function () {
    $address = Address::make([
        'street_number' => '123',
        'street_name' => 'Fake',
        'street_type' => 'Street',
        'suburb' => 'Auckland',
        'postcode' => '0600',
        'country' => null,
    ]);

    $this->assertSame('123 Fake Street Auckland 0600', $address->complete);
    $this->assertSame('123 Fake Street, Auckland, 0600', $address->fullAddress());
});

dataset('itReturnsStreetProvider', function () {
    yield 'Happy path' => [
        new Address([
            'street_name' => 'Fake',
            'street_type' => 'Street',
        ]),
        'Fake Street',
    ];

    yield 'Empty street type' => [
        new Address([
            'street_name' => 'Fake',
            'street_type' => '    ',
        ]),
        'Fake',
    ];

    yield 'Empty street name' => [
        new Address([
            'street_name' => '    ',
            'street_type' => 'Road',
        ]),
        'Road',
    ];

    yield 'Empty everything' => [
        new Address([
            'street_name' => '    ',
            'street_type' => '    ',
        ]),
        '',
    ];

    yield 'Null everything' => [
        new Address(), '',
    ];

    yield 'Null street name' => [
        new Address([
            'street_type' => 'Avenue',
        ]),
        'Avenue',
    ];
});

dataset('itReturnsFullAddressProvider', function () {
    yield 'Happy' => [
        new Address([
            'street_number' => '266',
            'street_name' => 'Marion',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => 'SA',
            'country' => 'Australia',
            'postcode' => '5000',
        ]),
        '266 Marion Road, Netley, SA, 5000',
    ];

    yield 'Empty street' => [
        new Address([
            'street_number' => '266',
            'suburb' => 'Netley',
            'state' => 'SA',
            'country' => 'Australia',
            'postcode' => '5000',
        ]),
        '266, Netley, SA, 5000',
    ];

    yield 'Sad' => [
        new Address(), '',
    ];
});

dataset('unitStreetNumberProvider', function () {
    yield 'Valid - no spaces' => [
        new Address([
            'street_number' => '5/266',
        ]),
        '5',
        '266',
    ];

    yield 'Valid - spaces' => [
        new Address([
            'street_number' => '5 / 266',
        ]),
        '5',
        '266',
    ];

    yield 'Valid - spaces after unit number' => [
        new Address([
            'street_number' => '5 /266',
        ]),
        '5',
        '266',
    ];

    yield 'Valid - spaces before street number' => [
        new Address([
            'street_number' => '5/ 266',
        ]),
        '5',
        '266',
    ];

    yield 'Empty unit number' => [
        new Address([
            'street_number' => '262',
        ]),
        null,
        '262',
    ];

    yield 'Empty street number' => [
        new Address([
            'street_number' => '',
        ]),
        null,
        '',
    ];
});

dataset('stateCountryProvider', function () {
    yield 'Australian Capital Territory' => ['Australian Capital Territory', null, false];

    yield 'New South Wales' => ['New South Wales', null, false];

    yield 'Northern Territory' => ['Northern Territory', null, false];

    yield 'Queensland' => ['Queensland', null, false];

    yield 'South Australia' => ['South Australia', null, false];

    yield 'Tasmania' => ['Tasmania', null, false];

    yield 'Victoria' => ['Victoria', null, false];

    yield 'Western Australia' => ['Western Australia', null, false];

    yield 'Florida' => ['Florida', null, true];

    yield 'Outside Australia (Country)' => ['Outside Australia', null, true];

    yield 'Outside Australia (State)' => [null, 'Outside Australia', true];

    yield 'Null' => [null, null, true];
});

dataset('completeAddressProvider', function () {
    yield 'Address with unit number' => [
        new Address([
            'street_number' => '31/266',
            'street_name' => 'Marion',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => 'SA',
            'country' => 'Australia',
            'postcode' => '5000',
        ]),
        '31/266 Marion Road Netley SA 5000',
    ];

    yield 'Address w/o unit number' => [
        new Address([
            'street_number' => '266',
            'street_name' => 'Marion',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => 'SA',
            'country' => 'Australia',
            'postcode' => '5000',
        ]),
        '266 Marion Road Netley SA 5000',
    ];

    yield 'Empty street' => [
        new Address([
            'street_number' => '266',
            'suburb' => 'Netley',
            'state' => 'SA',
            'country' => 'Australia',
            'postcode' => '5000',
        ]),
        '266 Netley SA 5000',
    ];

    yield 'Empty Address' => [
        new Address(), '',
    ];
});

dataset('addressLine2Provider', function () {
    yield 'No country' => [
        new Address([
            'street_number' => '31/266',
            'street_name' => 'Marion',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => 'SA',
            'country' => null,
            'postcode' => '5000',
        ]),
        'Netley, SA, 5000',
    ];

    yield 'No suburb' => [
        new Address([
            'street_number' => '31/266',
            'street_name' => 'Marion',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => 'SA',
            'country' => 'Australia',
            'postcode' => '5000',
        ]),
        'Netley, SA, 5000',
    ];

    yield 'No postcode' => [
        new Address([
            'street_number' => '266',
            'street_name' => 'Marion',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => 'SA',
            'country' => 'Australia',
            'postcode' => null,
        ]),
        'Netley, SA',
    ];

    yield 'Empty state' => [
        new Address([
            'street_number' => '266',
            'suburb' => 'Netley',
            'state' => null,
            'country' => 'Australia',
            'postcode' => '5000',
        ]),
        'Netley, 5000',
    ];

    yield 'Empty Address' => [
        new Address(), '',
    ];
});
