<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Lenders\Integrations\Westpac\DataTransferObjects\AddressesType;
use App\Models\Application\Address;
use App\Models\Application\Business;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class AddressesTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_addresses_for_a_business()
    {
        $dto = AddressesType::fromBusiness(
            $business = Business::factory([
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

        $this->assertTrue(Date::parse('2023-01-01')->equalTo($dto->address[0]->startAndEndDates->startDate));

        $this->assertMatchesXmlSnapshot($this->xmlWithoutUniqueIdentifiers($dto->toArray()));
    }

    /** @test */
    public function it_correctly_maps_addresses_for_a_person()
    {
        $this->assertMatchesXmlSnapshot($this->xmlWithoutUniqueIdentifiers(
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
        ));
    }
}
