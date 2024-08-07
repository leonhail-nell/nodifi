<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Types\Address;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mappping');

it('correctly maps a standard address', function () {
    $address = new Address($this->fixture('standard-address'));

    expect($address->toNodifi())->toBe([
        'street_number' => '46',
        'street_name' => 'Longwood',
        'street_type' => 'Road',
        'suburb' => 'Stirling',
        'state' => 'South Australia',
        'country' => 'Australia',
        'postcode' => '5152',
    ]);
});

it('correctly maps a standard unit address', function () {
    $address = new Address($this->fixture('standard-unit-address'));

    expect($address->toNodifi())->toBe([
        'street_number' => 'Unit 1, 46',
        'street_name' => 'Longwood',
        'street_type' => 'Road',
        'suburb' => 'Stirling',
        'state' => 'South Australia',
        'country' => 'Australia',
        'postcode' => '5152',
    ]);
});

it('handles empty values', function () {
    $fixture = $this->fixture('standard-address');

    // Set the entire array null
    array_walk_recursive($fixture, function (&$value) {
        $value = null;
    });

    $address = new Address($fixture);

    expect($address->toNodifi())->toBe([
        'street_number' => null,
        'street_name' => null,
        'street_type' => null,
        'suburb' => null,
        'state' => null,
        'country' => null,
        'postcode' => null,
    ]);
});

it('handles situations where street type is null when formatting the address', function () {
    $address = new Address([
        '@AustralianPostCode' => '5037',
        '@AustralianState' => 'SA',
        '@Country' => 'AU',
        'Standard' => [
            '@Level' => '1',
            '@StreetNumber' => '262',
            '@StreetName' => 'Marion',
        ],
        '@Suburb' => 'Netley',
        '@Type' => 'Standard',
    ]);

    Assert::assertArraySubset([
        'street_name' => 'Marion',
        'street_type' => null,
    ], $address->toNodifi());
});

it('handles situations where level type is null when formatting the address', function () {
    $address = new Address([
        '@AustralianPostCode' => '5037',
        '@AustralianState' => 'SA',
        '@Country' => 'AU',
        'Standard' => [
            '@Level' => '1',
            '@StreetNumber' => '262',
            '@StreetName' => 'Marion',
        ],
        '@Suburb' => 'Netley',
        '@Type' => 'Standard',
    ]);

    Assert::assertArraySubset([
        'street_number' => "1\n262",
    ], $address->toNodifi());
});
