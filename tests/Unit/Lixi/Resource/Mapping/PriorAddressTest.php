<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\PriorAddress;
use Tests\Unit\Lixi\Resource\Mapping;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class PriorAddressTest extends Mapping
{
    /** @test */
    public function it_correctly_maps_prior_address(): void
    {
        $address = new PriorAddress($this->fixture('prior-address'));

        $this->assertSame([
            'residential_situation' => 'Renter - Agent',
            'occupancy_situation' => 'Previous',
            'start_date' => '2012-04-01',
            'end_date' => '2020-03-31',
        ], $address->toNodifi());
    }

    /** @test */
    public function it_fingerprints_a_address(): void
    {
        $address = new PriorAddress([
            '@EndDate' => '2018-06-01',
            '@HousingStatus' => 'Boarding',
            '@StartDate' => '2005-01-01',
            '@x_ResidentialAddress' => 'Address_6460323',
            'Duration' => [
                '@Length' => 161,
                '@Units' => 'Months',
            ],
        ]);

        $this->assertSame(
            'e69451ea029691ee137837cae08fe54abe168edc',
            $address->fingerprint()
        );
    }
}
