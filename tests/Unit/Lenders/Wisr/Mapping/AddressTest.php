<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

use App\Lenders\Integrations\Wisr\DataTransferObjects\Address;
use App\Models\Application\Address as ApplicationAddress;
use App\Models\Application\Occupancy;
use App\Models\Application\Reference;
use Illuminate\Support\Facades\Date;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class AddressTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_an_address_object(): void
    {
        $this->assertMatchesJsonSnapshot(
            Address::fromModel($this->traveler->getApplication()->getPrimaryPerson()->current_occupancy)->toArray()
        );
    }

    /** @test */
    public function it_handles_occupancy_with_missing_address(): void
    {
        $occupancy = $this->traveler->getApplication()->getPrimaryPerson()->current_occupancy;
        $occupancy->address()->delete();

        $this->assertNull(
            Address::fromModel($occupancy)
        );
    }

    /** @test */
    public function it_sorts_occupancy_correct_order(): void
    {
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

        $this->assertSame('01/2023', $addressList[0]->toArray()['startDate']);
        $this->assertSame('03/2020', $addressList[1]->toArray()['startDate']);
        $this->assertSame('01/2013', $addressList[2]->toArray()['startDate']);
    }

    /** @test */
    public function it_omits_address_that_is_not_from_australia(): void
    {
        $occupancy = Occupancy::factory()->previous()->create([
            'address_id' => ApplicationAddress::factory()->newZealand(),
        ]);

        $this->assertNull(Address::fromModel($occupancy));
    }

    /** @test */
    public function it_omits_address_when_state_is_outside_australia(): void
    {
        $occupancy = Occupancy::factory()->previous()->create([
            'address_id' => ApplicationAddress::factory()->make([
                'state' => 'Outside Australia',
                'country' => null,
            ]),
        ]);

        $this->assertNull(Address::fromModel($occupancy));
    }

    /**
     * @test
     *
     * @dataProvider countryProvider
     */
    public function it_assumes_empty_country_is_australia(?string $country): void
    {
        $occupancy = Occupancy::factory()->previous()->create([
            'address_id' => ApplicationAddress::factory()->create([
                'country' => $country,
            ]),
        ]);

        $this->assertNotNull(Address::fromModel($occupancy));
    }

    /**
     * @test
     *
     * @dataProvider internationalProvider
     */
    public function it_does_not_permit_a_non_australian_address(string $country): void
    {
        $occupancy = Occupancy::factory()->previous()->create([
            'address_id' => ApplicationAddress::factory()->create([
                'country' => $country,
            ]),
        ]);

        $this->assertNull(Address::fromModel($occupancy));
    }

    public function countryProvider(): array
    {
        return [
            'Australia' => ['Australia'],
            'Null' => [null],
        ];
    }

    public function internationalProvider(): array
    {
        return [
            'Philippines' => ['Philippines'],
            'New Zealand' => ['New Zealand'],
        ];
    }

    /** @test */
    public function it_should_have_property_contact_details_from_address_reference(): void
    {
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
        $this->assertSame('Jane Smith', $addressDto->propertyContactName);
        $this->assertSame('0413688492', $addressDto->propertyContactNumber);
    }
}
