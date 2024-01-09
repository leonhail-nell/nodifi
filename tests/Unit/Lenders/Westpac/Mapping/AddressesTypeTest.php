<?php

declare(strict_types=1);

use App\Lenders\Integrations\Westpac\DataTransferObjects\AddressesType;
use App\Models\Application\Address;
use App\Models\Application\Business;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps addresses for a business', function () {
    $dto = AddressesType::fromBusiness(
        Business::factory([
            'date_registered_abn' => '2023-01-01',
        ])->hasAttached(Address::factory([
            'street_number' => '1A/262',
            'street_name' => 'Marion',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => Values\State::southAustralia(),
            'postcode' => '5037',
        ]))->create()
    );

    expect(Date::parse('2023-01-01')->equalTo($dto->address[0]->startAndEndDates->startDate))->toBeTrue();

    expect($this->xmlWithoutUniqueIdentifiers($dto->toArray()))->toMatchSnapshot();
});

it('correctly maps addresses for a person', function () {
    expect($this->xmlWithoutUniqueIdentifiers(
        AddressesType::fromPerson(
            Person::factory()->has(
                Occupancy::factory([
                    'start_date' => '2020-07-05',
                    'end_date' => null,
                ])->for(Address::factory([
                    'street_number' => '1A/262',
                    'street_name' => 'Marion',
                    'street_type' => 'Road',
                    'suburb' => 'Netley',
                    'state' => Values\State::southAustralia(),
                    'postcode' => '5037',
                ]))
            )->create()
        )->toArray()
    ))->toMatchSnapshot();
});
