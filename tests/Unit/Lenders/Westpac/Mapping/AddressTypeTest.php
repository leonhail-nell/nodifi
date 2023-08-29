<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Lenders\Integrations\Westpac\DataTransferObjects\AddressType;
use App\Models\Application\Address;
use App\Models\Application\Income;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class AddressTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_address_type()
    {
        $this->assertMatchesXmlSnapshot($this->xmlWithoutUniqueIdentifiers(
            AddressType::fromAddress(Address::factory()->make([
                'street_number' => '1A/262',
                'street_name' => 'Marion',
                'street_type' => 'Road',
                'suburb' => 'Netley',
                'state' => Values\State::southAustralia(),
                'postcode' => '5037',
            ]))->toArray()
        ));
    }

    /** @test */
    public function it_correctly_maps_address_type_from_income()
    {
        $this->assertMatchesXmlSnapshot($this->xmlWithoutUniqueIdentifiers(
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
        ));
    }

    /** @test */
    public function it_handles_income_without_address()
    {
        $this->assertNull(AddressType::fromIncome(Income::factory()->make()));
    }

    /** @test */
    public function it_correctly_maps_address_type_from_occupancy()
    {
        $this->assertMatchesXmlSnapshot($this->xmlWithoutUniqueIdentifiers(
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
        ));
    }

    /** @test */
    public function it_handles_occupancy_without_address()
    {
        $this->assertNull(AddressType::fromOccupancy(Occupancy::factory()->make()));
    }
}
