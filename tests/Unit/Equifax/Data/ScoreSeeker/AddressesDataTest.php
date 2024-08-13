<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\Address\AddressData;
use App\Equifax\Data\ScoreSeeker\Address\AddressesData;
use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\FormRequest\CountryCodeType;
use App\Equifax\Enums\State;
use App\Equifax\Enums\StreetType;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps address data without previous address', function () {
    $request = new FakeScoreSeekerRequest([
        'previousAddress' => null,
    ]);

    expect($data = AddressesData::from($request))
        ->address->toHaveCount(1)
        ->toArray()->toMatchSnapshot()

        ->and($data->address->first())
        ->unitNumber->toBe('12')
        ->streetNumber->toBe('4')
        ->streetName->toBe('Hunstman')
        ->streetType->toBe(StreetType::Centre)
        ->suburb->toBe('Pyrmont')
        ->state->toBe(State::NewSouthWales)
        ->postcode->toBe('2011')
        ->countryCode->toBe(CountryCodeType::Australia->toCode());
});

it('maps address data with previous and current address', function () {
    expect(AddressesData::fromRequest(new FakeScoreSeekerRequest()))
        ->address->toHaveCount(2)
        ->address->toContainOnlyInstancesOf(AddressData::class);
});

it('maps address data with nullable values', function (?string $value) {
    $request = new FakeScoreSeekerRequest([
        'currentAddress' => [
            'unitNumber' => $value,
            'streetNumber' => '4',
            'streetName' => 'Hunstman',
            'streetType' => $value,
            'suburb' => 'Pyrmont',
            'state' => State::NewSouthWales->value,
            'postcode' => $value,
            'countryCode' => CountryCodeType::Australia->value,
            'type' => AddressType::Current->value,
        ],
    ]);

    expect(AddressesData::from($request)->address->first()->toArray())
        ->toMatchArray([
            'scor:unit-number' => null,
            'scor:street-type' => null,
            'scor:postcode' => null,
        ]);
})->with([
    'Null input' => [null],
    'Empty input' => [''],
    'Only whitespace' => [' '],
]);
