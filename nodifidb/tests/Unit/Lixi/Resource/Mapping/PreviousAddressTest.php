<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\PreviousAddress;
use Tests\Unit\Lixi\Resource\MappingTest;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class PreviousAddressTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_previous_address()
    {
        $address = new PreviousAddress($this->fixture('previous-address'));

        $this->assertSame([
            'residential_situation' => 'Renter - Agent',
            'occupancy_situation' => 'Previous',
            'start_date' => '2012-04-01',
            'end_date' => '2020-03-25',
        ], $address->toNodifi());
    }
}
