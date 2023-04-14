<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

use App\Lenders\Integrations\Wisr\DataTransferObjects\Address;
use App\Models\Application\Address as ApplicationAddress;
use App\Models\Application\Occupancy;
use Illuminate\Support\Facades\Date;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Wisr\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class AddressTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_an_address_object()
    {
        $this->assertMatchesJsonSnapshot(
            Address::fromModel($this->traveler->getApplication()->getPrimaryPerson()->current_occupancy)->toArray()
        );
    }

    /** @test */
    public function it_handles_occupancy_with_missing_address()
    {
        $occupancy = $this->traveler->getApplication()->getPrimaryPerson()->current_occupancy;
        $occupancy->address()->delete();

        $this->assertNull(
            Address::fromModel($occupancy)
        );
    }

    /** @test */
    public function it_sorts_occupancy_correct_order()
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
    public function it_omits_address_that_is_not_from_australia()
    {
        $occupancy = Occupancy::factory()->previous()->create([
            'address_id' => ApplicationAddress::factory()->newZealand(),
        ]);

        $this->assertNull(Address::fromModel($occupancy));
    }

    /**
     * @test
     *
     * @dataProvider countryProvider
     */
    public function it_assumes_empty_country_is_australia(?string $country)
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
    public function it_does_not_permit_a_non_australian_address(string $country)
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
}
