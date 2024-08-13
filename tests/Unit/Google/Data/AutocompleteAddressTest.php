<?php

declare(strict_types=1);

namespace Tests\Unit\Google\Data;

use App\Google\Data\AddressComponent;
use App\Google\Data\AutocompleteAddress;
use App\Google\Data\Place;
use Spatie\LaravelData\DataCollection;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Data');

it('can handle the different known cases of streetNumber values', function (DataCollection $components, ?string $expected) {
    $place = Place::from([
        'id' => 'Place ID Hash String',
        'formattedAddress' => 'Complete Address String',
        'addressComponents' => $components,
    ]);
    $address = AutocompleteAddress::fromPlace($place);
    $this->assertInstanceOf(AutocompleteAddress::class, $address);

    expect($address->streetNumber)->toBe($expected);
})->with('streetNumberAddressComponentProvider');

it('can handle the different known cases of streetName and streetType values', function (
    AddressComponent $component,
    string $expectedName,
    string $expectedType,
) {
    $place = Place::from([
        'id' => 'Place ID Hash String',
        'formattedAddress' => 'Complete Address String',
        'addressComponents' => [$component],
    ]);
    $address = AutocompleteAddress::fromPlace($place);
    $this->assertInstanceOf(AutocompleteAddress::class, $address);

    expect($address->streetName)->toContain($expectedName);
    expect($address->streetType)->toContain($expectedType);
})->with('routeAddressComponentProvider');

it('can handle the different known cases of postcode values', function (AddressComponent $component, string $expected) {
    $address = AutocompleteAddress::fromPlace(Place::from([
        'id' => 'Place ID Hash String',
        'formattedAddress' => 'Complete Address String',
        'addressComponents' => [$component],
    ]));
    $this->assertInstanceOf(AutocompleteAddress::class, $address);

    expect($address->postcode)->toContain($expected);
})->with('postalCodeAddressComponentProvider');

it('can handle the different known cases of suburb values', function (DataCollection $components, string $expected) {
    $place = Place::from([
        'id' => 'Place ID Hash String',
        'formattedAddress' => 'Complete Address String',
        'addressComponents' => $components,
    ]);
    $address = AutocompleteAddress::fromPlace($place);
    $this->assertInstanceOf(AutocompleteAddress::class, $address);

    expect($address->suburb)->toContain($expected);
})->with('suburbAddressComponentProvider');

it('can handle the different known cases of state values', function (AddressComponent $component, string $expected) {
    $address = AutocompleteAddress::fromPlace(Place::from([
        'id' => 'Place ID Hash String',
        'formattedAddress' => 'Complete Address String',
        'addressComponents' => [$component],
    ]));
    $this->assertInstanceOf(AutocompleteAddress::class, $address);
    expect($address->state)->toContain($expected);
})->with('stateAddressComponentProvider');

it('can handle the different known cases of country values', function (AddressComponent $component, string $expected) {
    $address = AutocompleteAddress::fromPlace(Place::from([
        'id' => 'Place ID Hash String',
        'formattedAddress' => 'Complete Address String',
        'addressComponents' => [$component],
    ]));
    $this->assertInstanceOf(AutocompleteAddress::class, $address);

    expect($address->country)->toContain($expected);
})->with('countryAddressComponentProvider');

it('returns unit number and country code', function () {
    $place = Place::from([
        'id' => 'Place ID Hash String',
        'formattedAddress' => 'Complete Address String',
        'addressComponents' => new DataCollection(AddressComponent::class, [
            AddressComponent::from([
                'longText' => '1A',
                'shortText' => '',
                'types' => ['subpremise'],
                'languageCode' => '',
            ]),
            AddressComponent::from([
                'longText' => 'Australia',
                'shortText' => 'AU',
                'types' => ['country'],
                'languageCode' => '',
            ]),
        ]),
    ]);
    $address = AutocompleteAddress::fromPlace($place);
    $this->assertInstanceOf(AutocompleteAddress::class, $address);

    expect($address)
        ->unitNumber->toBe('1A')
        ->countryCode->toBe('AU');
});

dataset('streetNumberAddressComponentProvider', function () {
    yield 'premise_unit' => [
        fn () => new DataCollection(AddressComponent::class, [
            AddressComponent::from([
                'longText' => 'unit 1',
                'shortText' => '',
                'types' => ['subpremise'],
                'languageCode' => '',
            ]),
            AddressComponent::from([
                'longText' => '1234',
                'shortText' => '',
                'types' => ['street_number'],
                'languageCode' => '',
            ]),
        ]),
        'Unit 1/1234',
    ];

    yield 'premise_level' => [
        fn () => new DataCollection(AddressComponent::class, [
            AddressComponent::from([
                'longText' => 'level 200',
                'shortText' => '',
                'types' => ['subpremise'],
                'languageCode' => '',
            ]),
            AddressComponent::from([
                'longText' => '99',
                'shortText' => '',
                'types' => ['street_number'],
                'languageCode' => '',
            ]),
        ]),
        'Level 200/99',
    ];

    yield 'default_premise' => [
        fn () => new DataCollection(AddressComponent::class, [
            AddressComponent::from([
                'longText' => '4',
                'shortText' => '',
                'types' => ['subpremise'],
                'languageCode' => '',
            ]),
            AddressComponent::from([
                'longText' => '29',
                'shortText' => '',
                'types' => ['street_number'],
                'languageCode' => '',
            ]),
        ]),
        '4/29',
    ];

    yield 'street_number' => [
        fn () => new DataCollection(AddressComponent::class, [
            AddressComponent::from([
                'longText' => '1234',
                'shortText' => '',
                'types' => ['street_number'],
                'languageCode' => '',
            ]),
        ]),
        '1234',
    ];

    yield 'street_number_with_suffix' => [
        fn () => new DataCollection(AddressComponent::class, [
            AddressComponent::from([
                'longText' => '1b',
                'shortText' => '',
                'types' => ['street_number'],
                'languageCode' => '',
            ]),
        ]),
        '1b',
    ];

    yield 'street_number_range_with_prefix' => [
        fn () => new DataCollection(AddressComponent::class, [
            AddressComponent::from([
                'longText' => '3',
                'shortText' => '',
                'types' => ['subpremise'],
                'languageCode' => '',
            ]),
            AddressComponent::from([
                'longText' => '14-21',
                'shortText' => '',
                'types' => ['street_number'],
                'languageCode' => '',
            ]),
        ]),
        '3/14-21',
    ];

    yield 'street_corner' => [
        fn () => new DataCollection(AddressComponent::class, [
            AddressComponent::from([
                'longText' => 'Cnr',
                'shortText' => '',
                'types' => ['street_number'],
                'languageCode' => '',
            ]),
        ]),
        'Cnr',
    ];
});

dataset('routeAddressComponentProvider', function () {
    yield 'basic_route_road' => [
        fn () => AddressComponent::from([
            'longText' => 'Marion Road',
            'shortText' => '',
            'types' => ['route'],
            'languageCode' => '',
        ]),
        'Marion',
        'Road',
    ];

    yield 'basic_route_steet' => [
        fn () => AddressComponent::from([
            'longText' => 'Random Street',
            'shortText' => '',
            'types' => ['route'],
            'languageCode' => '',
        ]),
        'Random',
        'Street',
    ];

    yield 'route_with_suffix_in_name' => [
        fn () => AddressComponent::from([
            'longText' => 'North West East Highway',
            'shortText' => '',
            'types' => ['route'],
            'languageCode' => '',
        ]),
        'North West East',
        'Highway',
    ];

    yield 'route_with_suffix' => [
        fn () => AddressComponent::from([
            'longText' => 'Marion Road North',
            'shortText' => '',
            'types' => ['route'],
            'languageCode' => '',
        ]),
        'Marion',
        'Road North',
    ];

    yield 'route_with_double_suffix' => [
        fn () => AddressComponent::from([
            'longText' => 'Marion Road North West',
            'shortText' => '',
            'types' => ['route'],
            'languageCode' => '',
        ]),
        'Marion',
        'Road North West',
    ];

    yield 'long_street_name_route' => [
        fn () => AddressComponent::from([
            'longText' => 'Super Long Name Before End North Place',
            'shortText' => '',
            'types' => ['route'],
            'languageCode' => '',
        ]),
        'Super Long Name Before End North',
        'Place',
    ];

    yield 'long_street_name_route_with_dual_suffix' => [
        fn () => AddressComponent::from([
            'longText' => 'Super Long Name Before End North Street North West',
            'shortText' => '',
            'types' => ['route'],
            'languageCode' => '',
        ]),
        'Super Long Name Before End North',
        'Street North West',
    ];
});

dataset('postalCodeAddressComponentProvider', function () {
    yield 'postal_code_numbers' => [
        fn () => AddressComponent::from([
            'longText' => '5000',
            'shortText' => '',
            'types' => ['postal_code'],
            'languageCode' => '',
        ]),
        '5000',
    ];

    yield 'postal_code_alphanumeric' => [
        fn () => AddressComponent::from([
            'longText' => 'S1V2SY',
            'shortText' => '',
            'types' => ['postal_code'],
            'languageCode' => '',
        ]),
        'S1V2SY',
    ];
});

dataset('suburbAddressComponentProvider', function () {
    yield 'suburb_australia' => [
        fn () => new DataCollection(AddressComponent::class, [
            AddressComponent::from([
                'longText' => 'Netley',
                'shortText' => '',
                'types' => ['locality'],
                'languageCode' => '',
            ]),
            AddressComponent::from([
                'longText' => 'South Australia',
                'shortText' => '',
                'types' => ['administrative_area_level_1'],
                'languageCode' => '',
            ]),
        ]),
        'Netley',
    ];

    yield 'sub_locality_new_zealand' => [
        fn () => new DataCollection(AddressComponent::class, [
            AddressComponent::from([
                'longText' => 'Lansdowne',
                'shortText' => '',
                'types' => ['sublocality_level_1'],
                'languageCode' => '',
            ]),
            AddressComponent::from([
                'longText' => 'Masterton',
                'shortText' => '',
                'types' => ['locality'],
                'languageCode' => '',
            ]),
            AddressComponent::from([
                'longText' => 'Wellington',
                'shortText' => '',
                'types' => ['administrative_area_level_1'],
                'languageCode' => '',
            ]),
        ]),
        'Lansdowne, Masterton',
    ];

    yield 'takes_sub_locality_if_state_matches_locality_new_zealand' => [
        fn () => new DataCollection(AddressComponent::class, [
            AddressComponent::from([
                'longText' => 'Forrest Hill',
                'shortText' => '',
                'types' => ['sublocality_level_1'],
                'languageCode' => '',
            ]),
            AddressComponent::from([
                'longText' => 'Auckland',
                'shortText' => '',
                'types' => ['locality'],
                'languageCode' => '',
            ]),
            AddressComponent::from([
                'longText' => 'Auckland',
                'shortText' => '',
                'types' => ['administrative_area_level_1'],
                'languageCode' => '',
            ]),
        ]),
        'Forrest Hill',
    ];
});

dataset('stateAddressComponentProvider', function () {
    yield 'state_australia' => [
        fn () => AddressComponent::from([
            'longText' => 'South Australia',
            'shortText' => '',
            'types' => ['administrative_area_level_1'],
            'languageCode' => '',
        ]),
        'South Australia',
    ];

    yield 'state_new_zealand' => [
        fn () => AddressComponent::from([
            'longText' => 'Wellington',
            'shortText' => '',
            'types' => ['administrative_area_level_1'],
            'languageCode' => '',
        ]),
        'Wellington',
    ];
});

dataset('countryAddressComponentProvider', function () {
    yield 'country_australia' => [
        fn () => AddressComponent::from([
            'longText' => 'Australia',
            'shortText' => '',
            'types' => ['country'],
            'languageCode' => '',
        ]),
        'Australia',
    ];

    yield 'country_new_zealand' => [
        fn () => AddressComponent::from([
            'longText' => 'New Zealand',
            'shortText' => '',
            'types' => ['country'],
            'languageCode' => '',
        ]),
        'New Zealand',
    ];
});
