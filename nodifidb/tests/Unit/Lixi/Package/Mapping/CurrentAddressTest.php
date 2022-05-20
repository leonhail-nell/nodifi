<?php

namespace Tests\Unit\Lixi\Package\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\CurrentAddress;

class CurrentAddressTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_a_current_address()
    {
        $currentAddress = new CurrentAddress($this->fixture('current-address'));

        $this->assertSame([
            'residential_situation' => 'Renter - Agent',
            'start_date' => '2012-04-01',
        ], $currentAddress->toNodifi());
    }
}
