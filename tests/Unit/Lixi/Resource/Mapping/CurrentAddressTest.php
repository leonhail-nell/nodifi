<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\CurrentAddress;
use Tests\Unit\Lixi\Resource\Mapping;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class CurrentAddressTest extends Mapping
{
    /** @test */
    public function it_correctly_maps_a_current_address(): void
    {
        $address = new CurrentAddress($this->fixture('current-address'));

        $this->assertSame([
            'residential_situation' => 'Renter - Agent',
            'occupancy_situation' => 'Current',
            'start_date' => '2012-04-01',
        ], $address->toNodifi());
    }

    /** @test */
    public function it_fingerprints_a_address(): void
    {
        $address = new CurrentAddress([
            '@HousingStatus' => 'Boarding',
            '@StartDate' => '2005-01-01',
            '@x_ResidentialAddress' => 'Address_6460323',
            'Duration' => [
                '@Length' => 161,
                '@Units' => 'Months',
            ],
        ]);

        $this->assertSame(
            'be37979244b89813b677a0fa5190ad25b1b97c26',
            $address->fingerprint()
        );
    }
}
