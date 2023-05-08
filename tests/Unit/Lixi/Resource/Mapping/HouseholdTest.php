<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Household;
use Tests\Unit\Lixi\Resource\Mapping;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class HouseholdTest extends Mapping
{
    /** @test */
    public function it_correctly_maps_a_household(): void
    {
        $household = new Household($this->fixture('household'));

        $this->assertSame([
            'number_of_dependants' => 2,
            'age_of_dependants' => '7,6',
        ], $household->toNodifi());
    }
}
