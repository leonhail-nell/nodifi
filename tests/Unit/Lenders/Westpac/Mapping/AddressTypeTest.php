<?php

declare(strict_types=1);

use App\Lenders\Integrations\Westpac\DataTransferObjects\AddressType;
use App\Models\Application\Address;
use App\Models\Application\Income;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps address type', function () {
    expect($this->xmlWithoutUniqueIdentifiers(
        AddressType::fromAddress(Address::factory()->make([
            'street_number' => '1A/262',
            'street_name' => 'Marion',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => Values\State::southAustralia(),
            'postcode' => '5037',
        ]))->toArray()
    ))->toMatchSnapshot();
});

it('correctly maps address type from income', function () {
    expect($this->xmlWithoutUniqueIdentifiers(
        AddressType::fromIncome(Income::factory()->for(
            Address::factory([
                'street_number' => '1A/262',
                'street_name' => 'Marion',
                'street_type' => 'Road',
                'suburb' => 'Netley',
                'state' => Values\State::southAustralia(),
                'postcode' => '5037',
            ])
        )->create())->toArray()
    ))->toMatchSnapshot();
});

it('handles income without address', function () {
    expect(AddressType::fromIncome(Income::factory()->make()))->toBeNull();
});

it('correctly maps address type from occupancy', function () {
    expect($this->xmlWithoutUniqueIdentifiers(
        AddressType::fromOccupancy(Occupancy::factory()->for(
            Address::factory([
                'street_number' => '1A/262',
                'street_name' => 'Marion',
                'street_type' => 'Road',
                'suburb' => 'Netley',
                'state' => Values\State::southAustralia(),
                'postcode' => '5037',
            ])
        )->create([
            'start_date' => '2020-07-05',
            'end_date' => null,
        ]))->toArray()
    ))->toMatchSnapshot();
});

it('handles occupancy without address', function () {
    expect(AddressType::fromOccupancy(Occupancy::factory()->make()))->toBeNull();
});
