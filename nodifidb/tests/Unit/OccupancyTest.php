<?php

namespace Tests\Unit;

use App\Http\Helpers\Tests\FactoryHelpers;
use Resources;
use Tests\TenantedTestCase;

class OccupancyTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_the_current_occupancy()
    {
        /** @var \App\Models\Application\Occupancy $current */
        $current = FactoryHelpers::factory('occupancies')->state('current')->create();

        /** @var \App\Models\Application\Occupancy $other */
        $previous = FactoryHelpers::factory('occupancies')->state('previous')->create();

        /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Application\Occupancy> $occupancies */
        $occupancies = Resources::getModel('occupancies')::current()->get();

        $this->assertTrue($occupancies->contains('id', $current->id));
        $this->assertTrue($current->isCurrent());

        $this->assertFalse($occupancies->contains('id', $previous->id));
        $this->assertFalse($previous->isCurrent());
    }

    /** @test */
    public function it_identifies_the_previous_occupancy()
    {
        /** @var \App\Models\Application\Occupancy $current */
        $current = FactoryHelpers::factory('occupancies')->state('current')->create();

        /** @var \App\Models\Application\Occupancy $other */
        $previous = FactoryHelpers::factory('occupancies')->state('previous')->create();

        /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Application\Occupancy> $occupancies */
        $occupancies = Resources::getModel('occupancies')::previous()->get();

        $this->assertFalse($occupancies->contains('id', $current->id));
        $this->assertFalse($current->isPrevious());

        $this->assertTrue($occupancies->contains('id', $previous->id));
        $this->assertTrue($previous->isPrevious());
    }
}
